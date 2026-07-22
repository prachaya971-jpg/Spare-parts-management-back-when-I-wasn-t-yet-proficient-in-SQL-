<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

if (isset($_GET['id'])) {
    // รับค่า id จาก URL
    $purchase_id = $_GET['id'];

    // ดึงข้อมูลการซื้อจากฐานข้อมูล
    $sql = "SELECT * FROM purchases WHERE purchase_id = :purchase_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':purchase_id', $purchase_id);
    $stmt->execute();
    $purchase = $stmt->fetch();

    if (!$purchase) {
        // ถ้าไม่พบการซื้อที่ตรงกัน
        die("ไม่พบข้อมูลการซื้อที่ต้องการแก้ไข");
    }
} else {
    // ถ้าไม่มี id ใน URL
    die("ไม่พบ purchase_id");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากฟอร์ม
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $price_per_unit = $_POST['price_per_unit'];
    $total_price = $_POST['total_price'];
    $purchase_date = $_POST['purchase_date'];
    $remark = $_POST['remark'];

    // ตรวจสอบว่าข้อมูลไม่ว่าง
    if (!empty($product_id) && !empty($quantity) && !empty($price_per_unit) && !empty($total_price) && !empty($purchase_date)) {
        try {
            $pdo->beginTransaction();

            // ดึงจำนวนสินค้าเก่าก่อนอัปเดต
            $old_quantity = $purchase['quantity'];

            // อัปเดตจำนวนสินค้าในตาราง products (ลบจำนวนเก่าออกก่อน)
            $quantity_difference = $quantity - $old_quantity;
            $sql_stock_update = "UPDATE products
                                 SET stock_quantity = stock_quantity + :quantity_difference
                                 WHERE product_id = :product_id";
            $stmt_stock_update = $pdo->prepare($sql_stock_update);
            $stmt_stock_update->bindValue(':quantity_difference', $quantity_difference);
            $stmt_stock_update->bindValue(':product_id', $product_id);
            $stmt_stock_update->execute();

            // อัปเดตข้อมูลการซื้อ
            $sql_update = "UPDATE purchases 
                           SET 
                               product_id = :product_id, 
                               quantity = :quantity, 
                               price_per_unit = :price_per_unit, 
                               total_price = :total_price, 
                               purchase_date = :purchase_date, 
                               remark = :remark
                           WHERE purchase_id = :purchase_id";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->bindValue(':product_id', $product_id);
            $stmt_update->bindValue(':quantity', $quantity);
            $stmt_update->bindValue(':price_per_unit', $price_per_unit);
            $stmt_update->bindValue(':total_price', $total_price);
            $stmt_update->bindValue(':purchase_date', $purchase_date);
            $stmt_update->bindValue(':remark', $remark);
            $stmt_update->bindValue(':purchase_id', $purchase_id);
            $stmt_update->execute();

            // คำนวณราคาขาย (ราคาซื้อ * 1.20)
            $price = $price_per_unit * 1.20;

            // อัปเดตราคาซื้อและราคาขายในตาราง products
            $sql_update_product = "UPDATE products 
                                   SET purchase_price = :purchase_price, price = :price 
                                   WHERE product_id = :product_id";
            $stmt_update_product = $pdo->prepare($sql_update_product);
            $stmt_update_product->bindValue(':purchase_price', $price_per_unit);
            $stmt_update_product->bindValue(':price', $price);
            $stmt_update_product->bindValue(':product_id', $product_id);
            $stmt_update_product->execute();

            $pdo->commit();
            $success = "อัปเดตข้อมูลการซื้อสินค้าสำเร็จ!";
            header("Location: tablebuy.php?success=" . urlencode($success)); // เปลี่ยนเส้นทางไปยังหน้าซื้อสินค้า
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน.";
    }
}

// ดึงข้อมูลสินค้าจากฐานข้อมูลเพื่อแสดงใน dropdown
$sql_products = "SELECT product_id, product_name FROM products";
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
    <title>แก้ไขข้อมูลการซื้อสินค้า</title>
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
        <h2>แก้ไขข้อมูลการซื้อสินค้า</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="purchase_id" value="<?= $purchase['purchase_id'] ?>">



                <div class="mb-3">
                    <label for="product_id" class="form-label">สินค้า</label>
                    <select name="product_id" id="product_id" class="form-select" required>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= $product['product_id'] ?>" <?= $product['product_id'] == $purchase['product_id'] ? 'selected' : '' ?>>
                                <?= $product['product_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">จำนวน</label>
                    <input type="number" name="quantity" id="quantity" class="form-control"
                        value="<?= $purchase['quantity'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="price_per_unit" class="form-label">ราคาต่อหน่วย</label>
                    <input type="number" step="0.01" name="price_per_unit" id="price_per_unit" class="form-control"
                        value="<?= $purchase['price_per_unit'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="total_price" class="form-label">ราคารวม</label>
                    <input type="number" step="0.01" name="total_price" id="total_price" class="form-control"
                        value="<?= $purchase['total_price'] ?>" readonly required>
                </div>

                <div class="mb-3">
                    <label for="purchase_date" class="form-label">วันที่ซื้อ</label>
                    <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="<?= $purchase['purchase_date'] ?>" required>
                </div>

                <div class="mb-3">
                    <label for="remark" class="form-label">หมายเหตุ</label>
                    <textarea name="remark" id="remark" class="form-control" readonly><?= $purchase['remark'] ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">อัปเดตข้อมูลการซื้อ</button>
            </form>
            <a href="tablebuy.php" class="btn btn-primary returnbut">กลับไปหน้าหลัก</a>
        </div>
    </div>
</body>
<script>
    // ดึงอ้างอิงถึง input fields
    const quantityInput = document.getElementById('quantity');
    const pricePerUnitInput = document.getElementById('price_per_unit');
    const totalPriceInput = document.getElementById('total_price');

    // ฟังก์ชันคำนวณราคารวม
    function calculateTotalPrice() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const pricePerUnit = parseFloat(pricePerUnitInput.value) || 0;
        const totalPrice = quantity * pricePerUnit;
        totalPriceInput.value = totalPrice.toFixed(2); // แสดงผลด้วยทศนิยม 2 ตำแหน่ง
    }

    // เพิ่ม event listener เพื่อเรียกใช้ฟังก์ชันเมื่อค่าถูกเปลี่ยน
    quantityInput.addEventListener('input', calculateTotalPrice);
    pricePerUnitInput.addEventListener('input', calculateTotalPrice);
</script>
</html>