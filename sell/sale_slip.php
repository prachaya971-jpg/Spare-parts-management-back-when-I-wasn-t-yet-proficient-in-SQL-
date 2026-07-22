<?php
require_once "../db_connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sale_id'])) {
    $sale_ids = $_POST['sale_id'];
    $customer_name = $_POST['customer_name'] ?? '';
    
    if (!empty($customer_name) && !empty($sale_ids)) {
        try {
            $pdo->beginTransaction();

            // เพิ่มข้อมูลชื่อผู้ซื้อ
            $sql = "INSERT INTO slip (customer_name_slip) VALUES (:customer_name)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['customer_name' => $customer_name]);

            $slip_id = $pdo->lastInsertId();
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "เกิดข้อผิดพลาด: " . $e->getMessage();
            exit;
        }
    }

    // เตรียมคำสั่ง SQL เพื่อดึงข้อมูลคำสั่งซื้อจากฐานข้อมูล
$placeholders = implode(',', array_fill(0, count($sale_ids), '?'));
$sql = "SELECT s.sale_id, s.product_id, s.customer_name, s.quantity, s.sell_price_per_unit, s.total_price, s.sale_date, pr.product_name, pr.brand, pr.model
        FROM sales s
        JOIN products pr ON s.product_id = pr.product_id
        WHERE s.sale_id IN ($placeholders)";
$stmt = $pdo->prepare($sql);
$stmt->execute($sale_ids);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (empty($rows)) {
        echo "ไม่พบข้อมูลคำสั่งซื้อ";
        exit;
    }

    // ดึงข้อมูล slip_id ล่าสุด
    $sql2 = "SELECT slip_id, customer_name_slip, slip_date 
             FROM slip 
             ORDER BY slip_id DESC 
             LIMIT 1";
    $stmt2 = $pdo->query($sql2);
    $row2 = $stmt2->fetch();
} else {
    echo "กรุณาเลือกคำสั่งซื้อ";
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .bill-container {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }

        .bill-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-right: 10%;
        }

        .bill-footer {
            text-align: center;
            right: 10%;
            display: flex;
            justify-content: space-around;
        }

        .bill-details {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .bill-header img {
            width: 150px;
            height: auto;
        }

        .no-print {
            margin-top: 20px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="bill-container" id="bill">
        <div class="bill-header">
            <img src="../u.png" alt="">
            <h2>ใบเสร็จ</h2>
        </div>
        <h3>ร้านอรุณอะไหล่ยนต์</h3>

        <div class="bill-details">
            <p><b>เลขที่สั่งซื้อ:</b> <?= htmlspecialchars($row2['slip_id']) ?></p>
            <p><b>ชื่อลูกค้า:</b> <?= htmlspecialchars($row2['customer_name_slip']) ?></p>
            <p><b>วันที่ออกใบเสร็จ:</b> <?= date('d/m/Y', strtotime($row2['slip_date'])) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>รายการ</th>
                        <th>ยี่ห้อ</th>
                        <th>รุ่น</th>
                        <th>จำนวน</th>
                        <th>ราคาต่อหน่วย</th>
                        <th>รวม</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalAmount = 0;
                    foreach ($rows as $row) {
                        $totalAmount += $row['total_price'];/*คำนวนราคาทั้งหมดไม่รวมภาษี*/
                        $totalvatAmount = $totalAmount*0.07;/*คำนวนภาษี*/
                        $totalAmountaddvat = $totalvatAmount+$totalAmount;/*คำนวนราคาทั้งหมดรวมภาษี*/
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= htmlspecialchars($row['brand']) ?></td>
                            <td><?= htmlspecialchars($row['model']) ?></td>
                            <td><?= htmlspecialchars($row['quantity']) ?></td>
                            <td><?= number_format($row['sell_price_per_unit']) ?> บาท</td>
                            <td><?= number_format($row['total_price']) ?> บาท</td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
            <br>
            <p><b>ภาษีมูลค่าเพิ่ม 7%:</b> <?= number_format($totalvatAmount, 2) ?> บาท</p>
            <p><b>ราคารวมภาษีมูลค่าเพิ่ม:</b> <?= number_format($totalAmountaddvat, 2) ?> บาท</p>
            <br>
            <div class="bill-footer">
                <p>ลายมือชื่อผู้ขาย<br>
                    (.......................) <br>
                    .........................</p>
                <p>ลายมือชื่อผู้ซื้อ<br>
                    (.......................) <br>
                    .........................</p>
            </div>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-success">ถ่ายใบเสร็จ</button>
        <button onclick="window.location='table_sellproduct.php'" class="btn btn-danger">กลับหน้าหลัก</button>
    </div>
</body>

</html>

<?php
// ปิดการเชื่อมต่อฐานข้อมูล
$pdo = null;
?>