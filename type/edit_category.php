<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

// ตรวจสอบว่ามีการส่งข้อมูล 'id' มาหรือไม่
if (isset($_GET['id'])) {
    $categoryId = $_GET['id'];

    // สร้างคำสั่ง SQL เพื่อดึงข้อมูลประเภทสินค้าที่จะทำการแก้ไข
    $sql = "SELECT * FROM categories WHERE category_id = :categoryId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':categoryId', $categoryId);
    $stmt->execute();

    // ตรวจสอบว่ามีข้อมูลประเภทสินค้าหรือไม่
    if ($stmt->rowCount() > 0) {
        // ดึงข้อมูลประเภทสินค้า
        $category = $stmt->fetch();
    } else {
        // ถ้าไม่พบข้อมูลประเภทสินค้านั้น
        die("ไม่พบข้อมูลประเภทสินค้าที่ต้องการแก้ไข");
    }

    // ตรวจสอบว่าได้มีการส่งข้อมูล POST มาเพื่ออัปเดตหรือไม่
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $categoryName = $_POST['category_name'];

        // ตรวจสอบให้แน่ใจว่าได้กรอกข้อมูลแล้ว
        if (!empty($categoryName)) {
            // สร้างคำสั่ง SQL เพื่ออัปเดตข้อมูลประเภทสินค้า
            $updateSql = "UPDATE categories SET category_name = :category_name WHERE category_id = :category_id";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->bindValue(':category_name', $categoryName);
            $updateStmt->bindValue(':category_id', $categoryId);

            if ($updateStmt->execute()) {
                // ถ้าอัปเดตสำเร็จ, ให้รีไดเรกไปหน้าหลัก (หรือหน้าที่คุณต้องการ)
                header('Location: tabletype.php');
                exit;
            } else {
                $error = "เกิดข้อผิดพลาดในการอัปเดตข้อมูลประเภทสินค้า.";
            }
        } else {
            $error = "กรุณากรอกชื่อประเภทสินค้า.";
        }
    }
} else {
    die("ไม่พบข้อมูลประเภทสินค้าที่ต้องการแก้ไข");
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขประเภทสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h3 class="text-center">แก้ไขประเภทสินค้า</h3>

        <!-- แสดงข้อความข้อผิดพลาด -->
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>

        <!-- ฟอร์มสำหรับแก้ไขประเภทสินค้า -->
        <form method="POST" action="">
            <div class="mb-3">
                <label for="category_name" class="form-label">ชื่อประเภทสินค้า</label>
                <input type="text" name="category_name" id="category_name" class="form-control" value="<?= htmlspecialchars($category['category_name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-success">อัปเดตข้อมูล</button>
            <a href="tabletype.php" class="btn btn-secondary">กลับ</a>
        </form>
    </div>
</body>

</html>
