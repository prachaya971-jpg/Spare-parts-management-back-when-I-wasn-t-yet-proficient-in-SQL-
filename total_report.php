<?php
// เชื่อมต่อฐานข้อมูล
require_once 'db_connection.php';

// Initialize the $searchQuery, $month, and $year variables (if they're not set)
$searchQuery = '';
$month = '';
$year = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['search'])) {
        // Get the search query from the form and sanitize it
        $searchQuery = htmlspecialchars($_POST['search']);
    }

    if (isset($_POST['month']) && !empty($_POST['month'])) {
        // Get the selected month
        $month = $_POST['month'];
    }

    if (isset($_POST['year']) && !empty($_POST['year'])) {
        // Get the selected year
        $year = $_POST['year'];
    }
}

// สร้างคำสั่ง SQL เพื่อดึงข้อมูลการขายสินค้า
$sql = "SELECT s.sale_id, s.product_id, s.customer_name, s.quantity, s.sell_price_per_unit, s.total_price, s.sale_date, s.remark, pr.product_name, pr.purchase_price, pr.model, pr.brand
        FROM sales s
        JOIN products pr ON s.product_id = pr.product_id";

// กรองข้อมูลตามเดือนและปี
if (!empty($month) && !empty($year)) {
    $sql .= " WHERE MONTH(s.sale_date) = :month AND YEAR(s.sale_date) = :year";
} elseif (!empty($searchQuery)) {
    $sql .= " WHERE pr.product_name LIKE :searchQuery OR s.customer_name LIKE :searchQuery";
}

// เตรียมคำสั่ง SQL
$stmt = $pdo->prepare($sql);

// ผูกค่าตัวแปร (ถ้ามีการค้นหา หรือเลือกเดือนและปี)
if (!empty($searchQuery)) {
    // Bind the search query to the prepared statement for both product name and customer name
    $stmt->bindValue(':searchQuery', '%' . $searchQuery . '%');
}
if (!empty($month) && !empty($year)) {
    // Bind the selected month and year to the prepared statement
    $stmt->bindValue(':month', $month);
    $stmt->bindValue(':year', $year);
}

// ดึงข้อมูลจากฐานข้อมูล
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
    <title>รายงานการขายสินค้า</title>
</head>

<body>
    <div class="container-main">
        <!-- เมนู -->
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

        <!-- คอนเทนต์ -->
        <div class="content">
            <h3 class="text-center">รายงานการขายสินค้า</h3>

            <!-- ค้นหา -->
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
            

            <!-- ตาราง -->
            <div id="sale-table">
                <h4 class="mt-5">รายการขายสินค้า</h4>
                <table class="type1">
                    <thead>
                        <tr>
                            <th>ชื่อสินค้า</th>
                            <th>ยี่ห้อ</th>
                            <th>รุ่น</th>
                            <th>จำนวน</th>
                            <th>ราคาซื้อต่อหน่วย</th>
                            <th>ราคาขายต่อหน่วย</th>
                            <th>ราคาทั้งหมดรวมภาษี</th>
                            <th>วันที่ขาย</th>
                            <th>กำไรสุทธิ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ดึงข้อมูลการขายจากฐานข้อมูล -->
                        <?php
                        // คำนวณยอดรวม
                        $totalSales = 0;
                        $totalCost = 0;
                        $totalProfit = 0;

                        // ดึงข้อมูลการขายจากฐานข้อมูล
                        if ($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch()) {
                                // คำนวณกำไรสุทธิ
                                $profit = $row['total_price'] - ($row['purchase_price'] * $row['quantity']);

                                // เพิ่มยอดรวม
                                $totalSales += $row['total_price'];
                                $totalCost += $row['purchase_price'] * $row['quantity'];
                                $totalProfit += $profit;
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                    <td><?= htmlspecialchars($row['brand']) ?></td>
                                    <td><?= htmlspecialchars($row['model']) ?></td>
                                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                                    <td><?= number_format($row['purchase_price'], 2) ?></td>
                                    <td><?= number_format($row['sell_price_per_unit'], 2) ?></td>
                                    <td><?= number_format($row['total_price']*0.07+($row['total_price']), 2) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['sale_date'])) ?></td>
                                    <td><?= number_format($profit, 2) ?></td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="7">ไม่พบข้อมูล</td>
                            </tr>
                        <?php } ?>
                        <!-- แสดงยอดรวมหลังจากตาราง -->
                        <tr class="border-top">
                            <th colspan="2">ยอดขายรวม</th>
                            <td><?= number_format($totalSales, 2) ?></td>
                            <th colspan="2">ต้นทุนรวม</th>
                            <td><?= number_format($totalCost, 2) ?></td>
                            <th colspan="2">กำไรรวม</th>
                            <td><?= number_format($totalProfit, 2) ?></td>
                        </tr>
                </table>
            </div>
        </div>
    </div>
</body>

</html>