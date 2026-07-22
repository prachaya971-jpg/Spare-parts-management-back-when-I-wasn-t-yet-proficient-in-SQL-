<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

// รับค่าคำค้นหาจากฟอร์ม (ถ้ามี)
$searchQuery = isset($_POST['search']) ? $_POST['search'] : '';

// สร้างคำสั่ง SQL
$sql = "SELECT p.product_id, p.product_name, p.brand, p.model, p.price, p.stock_quantity, p.image_url,p.purchase_price, c.category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.category_id";

// เพิ่มเงื่อนไขการค้นหา
if (!empty($searchQuery)) {
    $sql .= " WHERE p.product_name LIKE :searchQuery OR p.brand LIKE :searchQuery OR c.category_name LIKE :searchQuery";
}

// เตรียมคำสั่ง SQL
$stmt = $pdo->prepare($sql);

// ผูกค่าตัวแปร (ถ้ามีการค้นหา)
if (!empty($searchQuery)) {
    $stmt->bindValue(':searchQuery', '%' . $searchQuery . '%');
}

// ดึงข้อมูลจากฐานข้อมูล
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตารางสินค้า</title>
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
        .menu img {
    max-width: 100%;
    height: auto;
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
            max-width: 80px;
            width: auto;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }
    
    </style>
</head>

<body>

    <div class="container-main">
        <!-- เมนู -->
        <div class="menu"><center><img src="../u.png" alt="" width="500" height="450"></center>

            <ul>
                <li><a href="table_show.php">สินค้า</a></li>
                <li><a href="../type/tabletype.php">ประเภทสินค้า</a></li>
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
        
            <h3 class="text-center">ตารางสินค้า</h3>

            <!-- ค้นหา -->
            <div class="search-container">
                <form method="POST" action="">
                    <input type="text" name="search" class="form-control" placeholder="ค้นหาสินค้า" value="<?= htmlspecialchars($searchQuery) ?>">
                    <button type="submit" class="btn btn-dark">ค้นหา</button>
                </form>
            </div>

            <!-- ปุ่มเพิ่มเติม -->
           

            <!-- ตาราง -->
            <div id="product-table">
                <h4 class="mt-5">รายการสินค้า</h4>
                <table class="type1">
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>ยี่ห้อ</th>
                            <th>รุ่น</th>
                            <th>ประเภท</th>
                            <th>ราคาขาย</th>
                            <th>ราคาที่ซื้อ</th>
                            <th>จำนวนในสต็อก</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ดึงข้อมูลสินค้าจากฐานข้อมูล -->
                        <?php if ($stmt->rowCount() > 0) { ?>
                            <?php while ($row = $stmt->fetch()) { ?>
                                <tr>
                                    <td><a href="<?= htmlspecialchars($row['image_url']) ?>"target="blank"><img src="<?= htmlspecialchars($row['image_url']) ?>" alt="รูปสินค้า"></a></td>
                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><?= htmlspecialchars($row['brand']) ?></td>
                                    <td><?= htmlspecialchars($row['model']) ?></td>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td><?= number_format($row['price'], 2) ?> บาท</td>
                                    <td><?= number_format($row['purchase_price'], 2) ?>บาท</td>
                                    <td><?= htmlspecialchars($row['stock_quantity']) ?></td>
                                    <td>
                                        <a href="edit_product.php?id=<?= $row['product_id'] ?>" class="btn btn-warning">แก้ไข</a>
                                        <a href="delete_product.php?id=<?= $row['product_id'] ?>" class="btn btn-danger" onclick="return confirm('คุณต้องการลบสินค้านี้ใช่หรือไม่?');">ลบ</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="9">ไม่พบข้อมูล</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
