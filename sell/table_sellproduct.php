<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

// Initialize the $searchQuery variable (if it's not set)
$searchQuery = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    // Get the search query from the form and sanitize it
    $searchQuery = htmlspecialchars($_POST['search']);
}

// สร้างคำสั่ง SQL เพื่อดึงข้อมูลการขายสินค้า
$sql = "SELECT s.sale_id, s.product_id, s.customer_name, s.quantity, s.sell_price_per_unit, s.total_price, s.sale_date, s.remark, pr.product_name,pr.model,pr.brand
        FROM sales s
        JOIN products pr ON s.product_id = pr.product_id";

// If search query is provided, add WHERE condition to the SQL query
if (!empty($searchQuery)) {
    $sql .= " WHERE pr.product_name LIKE :searchQuery OR s.customer_name LIKE :searchQuery";
}

// เตรียมคำสั่ง SQL
$stmt = $pdo->prepare($sql);

// ผูกค่าตัวแปร (ถ้ามีการค้นหา)
if (!empty($searchQuery)) {
    // Bind the search query to the prepared statement for both product name and customer name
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
    <title>ตารางขายสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
        
        .menu .btn-success {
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
        .btn-info{
            background-color: #3cedf9;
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

        .mt-2 {
            display: inline-block;
        }

        .form-control {
            max-width: 500px;
            display: inline-block;
            position: relative;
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
        }.menu img {
    max-width: 100%;
    height: auto;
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
            <h3 class="text-center">ตารางขายสินค้า</h3>

            <!-- ค้นหา -->
            <div class="search-container">
                <form method="POST" action="table_sellproduct.php">
                    <input type="text" name="search" class="form-control" placeholder="ค้นหาสินค้า" value="<?= htmlspecialchars($searchQuery) ?>">
                    <button type="submit" class="btn btn-dark">ค้นหา</button>
                </form>
            </div>

            <!-- ปุ่มเพิ่มเติม -->
            <div>
                <a href="add_sale.php" class="btn btn-secondary">เพิ่ม</a>
                <a href="sale_slip_search.php" class="btn btn-info">ออกใบเสร็จ</a>
            </div>

            <!-- ตาราง -->
            <div id="sale-table">
                <h4 class="mt-5">รายการขายสินค้า</h4>
                <table class="type1">
                    <thead>
                        <tr>
                            <th>รหัสการขาย</th>
                            <th>ชื่อสินค้า</th>
                            <th>ยี่ห้อ</th>
                            <th>รุ่น</th>
                            <th>ชื่อลูกค้า</th>
                            <th>จำนวน</th>
                            <th>ราคาต่อหน่วย</th>
                            <th>ราคาทั้งหมด</th>
                            <th>วันที่ขาย</th>
                            <th>หมายเหตุ</th>
                            <th>คืนสินค้า</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ดึงข้อมูลการขายจากฐานข้อมูล -->
                        <?php if ($stmt->rowCount() > 0) { ?>
                            <?php while ($row = $stmt->fetch()) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['sale_id']) ?></td>
                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><?= htmlspecialchars($row['brand']) ?></td>
                                    <td><?= htmlspecialchars($row['model']) ?></td>
                                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                                    <td><?= number_format($row['sell_price_per_unit'], 2) ?></td>
<td><?= number_format($row['total_price'], 2) ?></td>

                                    <td><?= date('d/m/Y', strtotime($row['sale_date'])) ?></td>
                                    <td><?= htmlspecialchars($row['remark']) ?></td>
                                    <td>
                                        <a href="delete_sale.php?id=<?= htmlspecialchars($row['sale_id']) ?>"
                                           class="btn btn-danger"
                                           onclick="return confirm('คุณต้องการคืนสินค้านี้หรืนี้ใช่หรือไม่?');">คืนสินค้า</a>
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
