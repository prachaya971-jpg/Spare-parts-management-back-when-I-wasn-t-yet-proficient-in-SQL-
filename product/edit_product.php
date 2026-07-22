<?php
// Include the database connection
require_once '../db_connection.php';

// Check if 'id' parameter is passed in the URL
if (isset($_GET['id'])) {
    $productId = $_GET['id'];

    // Fetch the product data based on the product_id
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :product_id");
    $stmt->execute([':product_id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        echo "ไม่พบสินค้าที่คุณต้องการแก้ไข";
        exit;
    }
} else {
    echo "ไม่พบข้อมูลสินค้า";
    exit;
}

// Handle form submission for editing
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
        $imagePath = $product['image_url']; // Keep the existing image if no new one is uploaded
    }

    // Update product data in the products table
    try {
        $sql_product = "UPDATE products 
                        SET product_name = :product_name, brand = :brand, model = :model, category_id = :category_id, 
                            price = :price, stock_quantity = :stock_quantity, purchase_price = :purchase_price, image_url = :image_url
                        WHERE product_id = :product_id";

        $stmt_product = $pdo->prepare($sql_product);
        $stmt_product->execute([
            ':product_name' => $productName,
            ':brand' => $brand,
            ':model' => $model,
            ':category_id' => $categoryId,
            ':price' => $salePrice, // ราคาขายที่คำนวณไว้
            ':stock_quantity' => $stockQuantity,
            ':purchase_price' => $buy, // ราคาที่ซื้อมา
            ':image_url' => $imagePath,
            ':product_id' => $productId
        ]);

        echo "<script>alert('แก้ไขสินค้าเรียบร้อย!'); window.location.href = 'table_show.php';</script>";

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
    <title>แก้ไขสินค้า</title>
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
    <h2>แก้ไขสินค้า</h2>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <!-- Product Name -->
        <div class="mb-3">
            <label class="form-label">ชื่อสินค้า:</label>
            <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
        </div>

        <!-- Brand -->
        <div class="mb-3">
            <label class="form-label">ยี่ห้อ:</label>
            <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($product['brand']) ?>" required>
        </div>

        <!-- Model -->
        <div class="mb-3">
            <label class="form-label">รุ่น:</label>
            <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($product['model']) ?>" required>
        </div>

        <!-- Purchase Price -->
        <div class="mb-3">
            <label class="form-label">ราคาซื้อ:</label>
            <input type="number" name="purchase_price" class="form-control" value="<?= htmlspecialchars($product['purchase_price']) ?>" required>
        </div>

        <!-- Stock Quantity -->
        <div class="mb-3">
            <label class="form-label">จำนวนที่มี:</label>
            <input type="number" name="stock_quantity" class="form-control" value="<?= htmlspecialchars($product['stock_quantity']) ?>" readonly>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">รูปภาพ:</label>
            <input type="file" name="image" accept="image/*">
            <br>
            <?php if ($product['image_url']): ?>
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Product Image" width="100">
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">รหัสประเภท:</label>
            <select name="category_id" class="form-control" required>
                <?php
                // ดึงข้อมูล categories จากฐานข้อมูล
                $stmt = $pdo->query("SELECT category_id, category_name FROM categories");
                while ($row = $stmt->fetch()) {
                    $selected = $row['category_id'] == $product['category_id'] ? 'selected' : '';
                    echo "<option value='" . $row['category_id'] . "' $selected>" . $row['category_name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">แก้ไขสินค้า</button>
    </form>
    <a href="table_show.php" class="returnbut">กลับไปหน้าหลัก</a>
</div>

</body>
</html>
