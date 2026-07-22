<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากฟอร์ม
    $category_name = $_POST['category_name'];

    // ตรวจสอบว่าข้อมูลไม่ว่าง
    if (!empty($category_name)) {
        // คำสั่ง SQL สำหรับการเพิ่มข้อมูลประเภท
        $sql = "INSERT INTO categories (category_name) VALUES (:category_name)";

        // เตรียมคำสั่ง SQL
        $stmt = $pdo->prepare($sql);

        // ผูกค่าตัวแปร
        $stmt->bindValue(':category_name', $category_name);

        // เรียกใช้งานคำสั่ง SQL
        if ($stmt->execute()) {
            $success = "เพิ่มประเภทสินค้าเรียบร้อยแล้ว!";
        } else {
            $error = "เกิดข้อผิดพลาดในการเพิ่มประเภทสินค้า.";
        }
    } else {
        $error = "กรุณากรอกชื่อประเภทสินค้า.";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>เพิ่มประเภทสินค้า</title>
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
    <h2>เพิ่มประเภทสินค้า</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ชื่อประเภทสินค้า:</label>
            <input type="text" name="category_name" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">เพิ่มประเภทสินค้า</button>
    </form>
    <a href="tabletype.php" class="btn btn-primary returnbut">กลับไปหน้าหลัก</a>
</div>

</body>
</html>
