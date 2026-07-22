<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

// ตรวจสอบว่ามีการส่งข้อมูล 'id' มาหรือไม่
if (isset($_GET['id'])) {
    $categoryId = $_GET['id'];

    // ตรวจสอบว่ามีสินค้าในประเภทสินค้านี้หรือไม่
    $sqlCheck = "SELECT COUNT(*) FROM products WHERE category_id = :category_id";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->bindValue(':category_id', $categoryId);
    $stmtCheck->execute();
    $count = $stmtCheck->fetchColumn();

    if ($count > 0) {
        // หากมีสินค้าในประเภทนี้, แสดงข้อความแจ้งเตือน
        $error = "ไม่สามารถลบประเภทสินค้านี้ได้ เนื่องจากมีสินค้าภายในประเภทนี้";
    } else {
        // ถ้าไม่มีสินค้าในประเภทนี้, ลบประเภทสินค้า
        $sql = "DELETE FROM categories WHERE category_id = :category_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId);

        // ดำเนินการลบข้อมูล
        if ($stmt->execute()) {
            // ถ้าลบสำเร็จ, รีไดเรกไปหน้าหลัก (หรือหน้าที่คุณต้องการ)
            header('Location: tabletype.php');
            exit;
        } else {
            // ถ้ามีข้อผิดพลาดในการลบข้อมูล
            die("เกิดข้อผิดพลาดในการลบข้อมูลประเภทสินค้า");
        }
    }
} else {
    die("ไม่พบข้อมูลประเภทสินค้าที่ต้องการลบ");
}
?>

<!-- แสดงข้อความแจ้งเตือน -->
<?php if (isset($error)) { ?>
    <script>
        alert("<?php echo $error; ?>");
        window.location.href = "tabletype.php";
    </script>
<?php } ?>
