<?php
// เชื่อมต่อฐานข้อมูล
require_once 'db_connection.php';

// ตัวแปรสำหรับค้นหาเดือนและปี
$month = $_POST['month'] ?? '';
$year = $_POST['year'] ?? '';

// สร้างคำสั่ง SQL
$sql = "SELECT p.purchase_id, pr.product_name, pr.brand, pr.model, p.quantity, 
               p.price_per_unit, p.total_price, p.purchase_date, p.remark
        FROM purchases p
        JOIN products pr ON p.product_id = pr.product_id";

// กรองตามเดือนและปี
if (!empty($month) && !empty($year)) {
    $sql .= " WHERE MONTH(p.purchase_date) = :month AND YEAR(p.purchase_date) = :year";
}

// เตรียมคำสั่ง SQL
$stmt = $pdo->prepare($sql);

// ผูกค่าตัวแปร
if (!empty($month) && !empty($year)) {
    $stmt->bindValue(':month', $month);
    $stmt->bindValue(':year', $year);
}

// ดึงข้อมูลจากฐานข้อมูล
$stmt->execute();
?>
<!DOCTYPE html>
<html lang="th">
<style>
    body {
        background-color: #fffbd1 !important;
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
        width: 100% !important;
        margin-top: 20px !important;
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
        background-color: #ff4d4d !important;
        color: white !important;
        border: none !important;
        padding: 10px 20px !important;
        border-radius: 5px !important;
        font-size: 16px !important;
        cursor: pointer !important;
        transition: background-color 0.3s ease !important;
        width: 100% !important; 
        margin-top: 20px !important;
    }

    .btn-danger:hover {
        background-color: #cc0000 !important;
    }

    img {
        max-width: 100px;
        height: auto;
        border-radius: 8px;
    }

    tr.border-top {
        border-top: 1px solid black !important;
    }

    .menu img {
        max-width: 100%;
        height: auto;
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานการซื้อสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container-main">
        <!-- <div class="container mt-4"> -->
        <div class="menu">
            <center><img src="u.png" alt="" width="500" height="450"></center>

            <ul>
                <li><a href="product/table_show.php">สินค้า</a></li>
                <li><a href="type/tabletype.php">ประเภทสินค้า</a></li>
                <li><a href="buy/tablebuy.php">ตารางซื้อสินค้า</a></li>
                <li><a href="sell/table_sellproduct.php">ตารางขายสินค้า</a></li>
                <li><a href="total_report.php">รายงานผลการขาย</a></li>
                <li><a href="buy_report.php">รายงานการซื้อสินค้า</a></li>
            </ul>
            <form method="POST" action="/arun/logout.php">
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>

        </div>
        <div class="content">
            <h3 class="text-center">รายงานการซื้อสินค้า</h3>

            <!-- ฟอร์มเลือกเดือนและปี -->
            <form method="POST" class="mb-3">
                <div class="row">
                    <div class="col">
                        <select name="month" class="form-control">
                            <option value="">เลือกเดือน</option>
                            <option value="01">มกราคม</option>
                            <option value="02">กุมภาพันธ์</option>
                            <option value="03">มีนาคม</option>
                            <option value="04">เมษายน</option>
                            <option value="05">พฤษภาคม</option>
                            <option value="06">มิถุนายน</option>
                            <option value="07">กรกฎาคม</option>
                            <option value="08">สิงหาคม</option>
                            <option value="09">กันยายน</option>
                            <option value="10">ตุลาคม</option>
                            <option value="11">พฤศจิกายน</option>
                            <option value="12">ธันวาคม</option>
                        </select>
                    </div>
                    <div class="col">
                        <select name="year" class="form-control">
                            <option value="">เลือกปี</option>
                            <?php
                            $sqlYear = "SELECT DISTINCT YEAR(purchase_date) AS year FROM purchases ORDER BY year DESC";
                            $stmtYear = $pdo->prepare($sqlYear);
                            $stmtYear->execute();
                            while ($row = $stmtYear->fetch()) {
                                echo "<option value='{$row['year']}'>{$row['year']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-dark">ค้นหา</button>
                    </div>
                </div>
            </form>

            <!-- ตารางแสดงรายการซื้อ -->
            <h4 class="mt-5">รายการซื้อสินค้า</h4>
            <table class="type1">
                <thead>
                    <tr>
                        <th>ชื่อสินค้า</th>
                        <th>ยี่ห้อ</th>
                        <th>รุ่น</th>
                        <th>จำนวน</th>
                        <th>ราคาต่อหน่วย</th>
                        <th>ราคารวม</th>
                        <th>วันที่ซื้อ</th>
                        <th>หมายเหตุ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalCost = 0;

                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $totalCost += $row['total_price'];
                            echo "<tr>
                        <td>{$row['product_name']}</td>
                        <td>{$row['brand']}</td>
                        <td>{$row['model']}</td>
                        <td>{$row['quantity']}</td>
                        <td>" . number_format($row['price_per_unit'], 2) . "</td>
                        <td>" . number_format($row['total_price'], 2) . "</td>
                        <td>" . date('d/m/Y', strtotime($row['purchase_date'])) . "</td>
                        <td>{$row['remark']}</td>
                    </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>ไม่พบข้อมูล</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr class="border-top">
                        <th colspan="5">ต้นทุนรวม</th>
                        <th><?= number_format($totalCost, 2) ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</body>

</html>