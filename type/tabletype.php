<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

// รับค่าคำค้นหาจากฟอร์ม (ถ้ามี)
$searchQuery = isset($_POST['search']) ? $_POST['search'] : '';

// สร้างคำสั่ง SQL
$sql = "SELECT category_id, category_name FROM categories";

// เพิ่มเงื่อนไขการค้นหาจากทั้ง `category_name` และ `description`
if (!empty($searchQuery)) {
    $sql .= " WHERE category_name LIKE :searchQuery";
}

// เตรียมคำสั่ง SQL
$stmt = $pdo->prepare($sql);

// ผูกค่าตัวแปร (ถ้ามีการค้นหา)
if (!empty($searchQuery)) {
    $stmt->bindValue(':searchQuery', '%' . $searchQuery . '%');
}

// ดึงข้อมูลจากฐานข้อมูล
$stmt->execute();
function formatCategoryId($id) {
    return 'C' . str_pad($id, 3, '0', STR_PAD_LEFT);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประเภทสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
           body {
            background-color: #fffbd1;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container-main {
            display: flex;
            height: 100vh;
        }

        .menu {
            width: 200px;
            background-color: #fffce3;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }
        .menu img {
    max-width: 100%;
    height: auto;
}

        .menu h3 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }

        .menu ul {
            list-style-type: none;
            padding: 0;
        }

        .menu ul li {
            margin-bottom: 10px;
        }

        .menu ul li a {
            text-decoration: none;
            color: #000;
            display: block;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .menu ul li a:hover {
            background-color: #555;
            color: #fff;
        }

        .menu form {
            text-align: center;
        }

        .menu .btn-danger {
            width: 100%;
            margin-top: 20px;
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        table.type1 {
            width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
            margin-top: 20px;
        }

        table.type1 th,
        table.type1 td {
            padding: 10px;
        }

        .search-container {
            margin-bottom: 20px;
        }

        .btn-secondary {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: #0056b3;
        }

        .mt-2{
            display: inline-block;
        }

        .form-control{
            max-width: 500px;
            display: inline-block;
            position:relative;
        }
        
        .btn-green {
            margin-right: 10px;
        }

        .btn-warning {
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-danger {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #cc0000;  
        }
        img {
            max-width: 100px;
            height: auto;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container-main">
        <!-- เมนู -->
        <div class="menu">
        <center><img src="../u.png" alt="" width="500" height="450"></center>

            <ul>
                <li><a href="../product/table_show.php">สินค้า</a></li>
                <li><a href="tabletype.php">ประเภทสินค้า</a></li>
                <li><a href="../buy/tablebuy.php">ตารางซื้อสินค้า</a></li>
                <li><a href="../sell/table_sellproduct.php">ตารางขายสินค้า</a></li>
                <li><a href="../total_report.php">รายงานผลการขาย</a></li>
                <li><a href="../buy_report.php">รายงานการซื้อสินค้า</a></li>
            </ul>
            <form method="POST" action="/arun/logout.php">
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>
        </div>

        <!-- คอนเทนต์ -->
        <div class="content">
            <h3 class="text-center">ประเภทสินค้า</h3>

            <!-- ค้นหา -->
            <div class="search-container">
                <form method="POST" action="">
                    <input type="text" name="search" class="form-control" placeholder="ค้นหาประเภทสินค้า" value="<?= htmlspecialchars($searchQuery) ?>">
                    <button type="submit" class="btn btn-dark">ค้นหา</button>
                </form>
            </div>

            <!-- ปุ่มเพิ่มเติม -->
            <div>
                <a href="add.php" class="btn btn-secondary">เพิ่มประเภทสินค้า</a>
            </div>

            <!-- ตาราง -->
            <div id="category-table">
                <h4 class="mt-5">รายการประเภทสินค้า</h4>
                <table class="type1">
                <thead>
                        <tr>
                            <th>รหัสประเภทสินค้า</th>
                            <th>ชื่อประเภท</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ดึงข้อมูลประเภทสินค้าจากฐานข้อมูล -->
                        <?php if ($stmt->rowCount() > 0) { ?>
                            <?php while ($row = $stmt->fetch()) { ?>
                                <tr>
                                    <td><?= htmlspecialchars(formatCategoryId($row['category_id'])) ?></td>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td>
                                        <a href="edit_category.php?id=<?= $row['category_id'] ?>" class="btn btn-warning">แก้ไข</a>
                                        <a href="delete_category.php?id=<?= $row['category_id'] ?>" class="btn btn-danger" onclick="return confirm('คุณต้องการลบประเภทสินค้านี้ใช่หรือไม่?');">ลบ</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="3">ไม่พบข้อมูล</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
