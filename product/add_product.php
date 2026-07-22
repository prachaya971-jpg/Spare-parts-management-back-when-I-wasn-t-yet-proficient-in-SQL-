<?php
// Include the database connection
require_once '../db_connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $productName = $_POST['product_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $categoryId = $_POST['category_id'];
    $price = $_POST['price'];
    $stockQuantity = $_POST['stock_quantity'];
    $buy = $_POST['purchase_price']; // Price at which product is bought

    // คำนวณราคาขาย (เพิ่มกำไร 20%)
    $salePrice = $buy * 1.2;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $imagePath = '../uploads/' . $imageName;

        // Move the uploaded image to the 'uploads' directory
        move_uploaded_file($imageTmp, $imagePath);
    } else {
        $imagePath = ''; // Default if no image is uploaded
    }

    // Insert product data into the products table
    try {
        // Insert the product data into the products table
        $sql_product = "INSERT INTO products (product_name, brand, model, category_id, price, stock_quantity, purchase_price, image_url)
                        VALUES (:product_name, :brand, :model, :category_id, :price, :stock_quantity, :purchase_price, :image_url)";
        
        $stmt_product = $pdo->prepare($sql_product);
        $stmt_product->execute([
            ':product_name' => $productName,
            ':brand' => $brand,
            ':model' => $model,
            ':category_id' => $categoryId,
            ':price' => $salePrice, // ราคาขายที่คำนวณไว้
            ':stock_quantity' => $stockQuantity,
            ':purchase_price' => $buy, // ราคาที่ซื้อมา
            ':image_url' => $imagePath
        ]);

        // Get the last inserted product_id
        $productId = $pdo->lastInsertId();

        // Insert purchase data into the purchases table
        $purchaseDate = date('Y-m-d');  // ใช้วันที่ปัจจุบันสำหรับวันที่ซื้อ
        $note = "สั่งสินค้าใหม่"; // หมายเหตุ

        $totalPrice = $buy * $stockQuantity;  // คำนวณราคารวมจากราคาซื้อ * จำนวนที่ซื้อ

        // Insert data into the purchases table, including price_per_unit
        $sql_purchase = "INSERT INTO purchases (product_id, purchase_date, quantity, total_price, price_per_unit, remark)
                         VALUES (:product_id, :purchase_date, :quantity, :total_price, :price_per_unit, :note)";
        
        $stmt_purchase = $pdo->prepare($sql_purchase);
        $stmt_purchase->execute([
            ':product_id' => $productId,
            ':purchase_date' => $purchaseDate,
            ':quantity' => $stockQuantity,
            ':total_price' => $totalPrice, // ราคารวมจากราคาซื้อ
            ':price_per_unit' => $buy, // ราคาซื้อสำหรับแต่ละหน่วย
            ':note' => $note
        ]);

        echo "<script>alert('เพิ่มสินค้าเรียบร้อย!'); window.location.href = 'table_show.php';</script>";

    } catch (PDOException $e) {
        $error = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>เพิ่มสินค้า</title>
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
    <h2>เพิ่มสินค้า</h2>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <!-- Product Name -->
        <div class="mb-3">
            <label class="form-label">ชื่อสินค้า:</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>

        <!-- Brand -->
        <div class="mb-3">
            <label class="form-label">ยี่ห้อ:</label>
            <input type="text" name="brand" class="form-control" required>
        </div>

        <!-- Model -->
        <div class="mb-3">
            <label class="form-label">รุ่น:</label>
            <input type="text" name="model" class="form-control" required>
        </div>

       
        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">ราคาซื้อ:</label>
            <input type="number" name="purchase_price" class="form-control" required>
        </div>

        <!-- Stock Quantity -->
        <div class="mb-3">
            <label class="form-label">จำนวนที่มี:</label>
            <input type="number" name="stock_quantity" class="form-control" required>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">รูปภาพ:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="form-label">รหัสประเภท:</label>
            <select name="category_id" class="form-control" required>
                <?php
                // ดึงข้อมูล categories จากฐานข้อมูล
                $stmt = $pdo->query("SELECT category_id, category_name FROM categories");
                while ($row = $stmt->fetch()) {
                    echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success savebut">เพิ่มสินค้า</button>
    </form>
    <a href="../buy/tablebuy.php" class="returnbut">กลับไปหน้าหลัก</a>
</div>

</body>
</html>
