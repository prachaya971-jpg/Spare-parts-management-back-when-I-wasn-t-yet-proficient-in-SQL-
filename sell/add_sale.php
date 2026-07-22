<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากฟอร์ม
    $product_id = $_POST['product_id'];
    $customer_name = $_POST['customer_name'];
    $quantity = $_POST['quantity'];
    $price_per_unit = $_POST['price_per_unit'];
    $total_price = $_POST['total_price'];  // ได้รับค่าจากฟอร์ม
    $sale_date = $_POST['sale_date'];
    $remark = $_POST['remark'];

    // ตรวจสอบว่าข้อมูลไม่ว่าง
    if (!empty($product_id) && !empty($quantity) && !empty($price_per_unit) && !empty($total_price) && !empty($sale_date)) {
        // คำสั่ง SQL สำหรับการเพิ่มข้อมูลการซื้อ
        $sql = "INSERT INTO sales (product_id, customer_name, quantity, sell_price_per_unit, total_price, sale_date, remark) 
                VALUES (:product_id, :customer_name, :quantity, :price_per_unit, :total_price, :sale_date, :remark)";

        // เตรียมคำสั่ง SQL
        $stmt = $pdo->prepare($sql);

        // ผูกค่าตัวแปร
        $stmt->bindValue(':product_id', $product_id);
        $stmt->bindValue(':customer_name', $customer_name);
        $stmt->bindValue(':quantity', $quantity);
        $stmt->bindValue(':price_per_unit', $price_per_unit);
        $stmt->bindValue(':total_price', $total_price);
        $stmt->bindValue(':sale_date', $sale_date);
        $stmt->bindValue(':remark', $remark);

        //อัพเดต stock
        $sql_update_stock = "UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE product_id = :product_id";
            $stmt_update_stock = $pdo->prepare($sql_update_stock);
            $stmt_update_stock->bindValue(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_update_stock->bindValue(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_update_stock->execute();

        // เรียกใช้งานคำสั่ง SQL
        if ($stmt->execute()) {
            $success = "บันทึกการขายสินค้าสำเร็จ!";
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึกการขายสินค้า.";
        }
    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน.";
    }
}

// ดึงข้อมูลสินค้าจากฐานข้อมูลเพื่อแสดงใน dropdown
$sql_products = "SELECT product_id, product_name, price FROM products";
$stmt_products = $pdo->prepare($sql_products);
$stmt_products->execute();
$products = $stmt_products->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>เพิ่มรายการขายสินค้า</title>
    <style>
        body {
            background-color: #fffbd1;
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
            flex-direction: column;
            align-items: center;
            display: flex;
            margin-top: 5px;
        }
        .btn-primary {
            background-color: #007bff;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>เพิ่มรายการขายสินค้า</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">สินค้า:</label>
            <select name="product_id" id="product_id" class="form-control" required>
                <option value="">เลือกสินค้า</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= $product['product_id'] ?>" data-price="<?= $product['price'] ?>">
                        <?= $product['product_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">ชื่อลูกค้า:</label>
            <input type="text" id="customer_name" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">จำนวนสินค้า:</label>
            <input type="number" id="quantity" name="quantity" class="form-control" required oninput="calculateTotalPrice()">
        </div>

        <div class="mb-3">
            <label class="form-label">ราคาต่อหน่วย:</label>
            <input type="number" id="price_per_unit" name="price_per_unit" class="form-control" required readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">ราคาทั้งหมด:</label>
            <input type="number" id="total_price" name="total_price" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">วันที่ขาย:</label>
            <input type="date" name="sale_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">หมายเหตุ:</label>
            <textarea name="remark" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">บันทึกการขายสินค้า</button>
    </form>
    <a href="table_sellproduct.php" class="btn btn-primary returnbut">กลับไปหน้าหลัก</a>
</div>

<script>
    document.getElementById('product_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const priceField = document.getElementById('price_per_unit');
        const price = selectedOption.getAttribute('data-price');

        if (price) {
            priceField.value = price; // เติมราคาต่อหน่วยในฟิลด์
            calculateTotalPrice(); // อัปเดตราคาทั้งหมดทันที
        } else {
            priceField.value = ''; // ล้างฟิลด์ถ้าไม่ได้เลือกสินค้า
        }
    });

    function calculateTotalPrice() {
        const quantity = document.getElementById('quantity').value;
        const pricePerUnit = document.getElementById('price_per_unit').value;
        const totalPrice = document.getElementById('total_price');

        if (quantity && pricePerUnit) {
            totalPrice.value = (quantity * pricePerUnit).toFixed(2); // คำนวณราคาทั้งหมด
        } else {
            totalPrice.value = ''; // ล้างช่องกรอกหากไม่กรอกข้อมูล
        }
    }
</script>

</body>
</html>
