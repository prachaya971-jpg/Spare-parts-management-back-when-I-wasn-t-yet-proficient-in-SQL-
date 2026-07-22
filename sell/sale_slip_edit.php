<?php
require '../db_connection.php';

// รับค่าชื่อลูกค้า (รองรับทั้ง GET และ POST)
$customer_name = isset($_GET['customer_name']) ? trim($_GET['customer_name']) : (isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '');

// ค้นหาข้อมูลขายตามชื่อลูกค้า
$sales_query = "
    SELECT s.sale_id, s.customer_name, s.quantity, p.product_name, DATE_FORMAT(s.sale_date, '%d/%m/%Y') AS formatted_date 
    FROM sales s
    INNER JOIN products p ON s.product_id = p.product_id
    WHERE s.customer_name LIKE :customer_name
";

$stmt = $pdo->prepare($sales_query);
$stmt->execute(['customer_name' => "%$customer_name%"]);
$sales_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
    <style>
        body {
            background-color: #fffbd1!important;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-container button {
            margin: 20px auto;
            display: block;
        }
        .returnbut {
            flex-direction: column!important;
            align-items: center!important;
            display: flex!important;
            margin-top: 5px!important;
        }
        .btn-primary {
            background-color: #007bff;
        }
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>กรอกข้อมูลใบเสร็จ</title>
</head>
<body>

<div class="form-container">

    <form method="POST" action="sale_slip.php">
    <input type="hidden" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>">
        <div id="sale-list">
            <div class="mb-3">
                <h2>เลือกคำสั่งซื้อ<h2>
                <select name="sale_id[]" class="form-select" required>
                    <option value="">เลือกรายการขาย</option>
                    <?php
                    if (count($sales_data) > 0) {
                        foreach ($sales_data as $row) {
                            echo "<option value='{$row['sale_id']}'>รหัสคำสั่งซื้อ: {$row['sale_id']} (สินค้า: {$row['product_name']} ลูกค้า: {$row['customer_name']} จำนวน: {$row['quantity']} วันที่: {$row['formatted_date']})</option>";
                        }
                    } else {
                        echo "<option value=''>ไม่มีข้อมูลคำสั่งซื้อ</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" onclick="addSaleRow()">เพิ่มคำสั่งซื้อ</button>
        <button type="submit" class="btn btn-success">ถ่ายใบเสร็จ</button>
    </form>

    <a href="table_sellproduct.php" class="btn btn-primary returnbut">กลับไปหน้าหลัก</a>
</div>

<script>
// แสดง SweetAlert2 ถ้าไม่มีข้อมูล
document.addEventListener("DOMContentLoaded", function() {
    let noData = <?php echo json_encode(count($sales_data) === 0); ?>;
    if (noData) {
        Swal.fire({
            icon: 'warning',
            title: 'ไม่พบข้อมูล',
            text: 'ไม่มีรายการขายสำหรับลูกค้านี้',
            confirmButtonText: 'ตกลง'
        });
    }
});

// เพิ่มแถวเลือกคำสั่งซื้อ
function addSaleRow() {
    let saleOptions = '<option value="">เลือกรายการขาย</option>';
    <?php foreach ($sales_data as $row) : ?>
        saleOptions += `<option value="<?= $row['sale_id'] ?>">รหัสคำสั่งซื้อ: <?= $row['sale_id'] ?> (สินค้า: <?= $row['product_name'] ?> จำนวน: <?= $row['quantity'] ?> วันที่: <?= $row['formatted_date'] ?>)</option>`;
    <?php endforeach; ?>

    const saleRow = `
    <div class="mb-3">
        <select name="sale_id[]" class="form-select" required>
            ${saleOptions}
        </select>
    </div>`;

    document.getElementById('sale-list').insertAdjacentHTML('beforeend', saleRow);
}
</script>

</body>
</html>

<?php $pdo = null; ?>
