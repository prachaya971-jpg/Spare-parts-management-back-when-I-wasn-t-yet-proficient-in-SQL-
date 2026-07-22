<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

if (isset($_GET['id'])) {
    // รับค่า id ของการขายจาก URL
    $sale_id = $_GET['id'];

    // ดึงข้อมูลการขายก่อนลบ เพื่อใช้คืนจำนวนสินค้าในสต็อก
    $sql_get_sale = "SELECT product_id, quantity FROM sales WHERE sale_id = :sale_id";
    $stmt_get_sale = $pdo->prepare($sql_get_sale);
    $stmt_get_sale->bindValue(':sale_id', $sale_id, PDO::PARAM_INT);
    $stmt_get_sale->execute();
    $sale = $stmt_get_sale->fetch();

    if ($sale) {
        // เก็บข้อมูลสินค้าและจำนวนที่ขาย
        $product_id = $sale['product_id'];
        $quantity = $sale['quantity'];

        // เริ่ม transaction
        $pdo->beginTransaction();

        try {
            // ลบข้อมูลการขาย
            $sql_delete_sale = "DELETE FROM sales WHERE sale_id = :sale_id";
            $stmt_delete_sale = $pdo->prepare($sql_delete_sale);
            $stmt_delete_sale->bindValue(':sale_id', $sale_id, PDO::PARAM_INT);
            $stmt_delete_sale->execute();

            // เพิ่มจำนวนสินค้ากลับไปในสต็อก
            $sql_update_stock = "UPDATE products SET stock_quantity = stock_quantity + :quantity WHERE product_id = :product_id";
            $stmt_update_stock = $pdo->prepare($sql_update_stock);
            $stmt_update_stock->bindValue(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_update_stock->bindValue(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_update_stock->execute();

            // ยืนยัน transaction
            $pdo->commit();

            // ส่งข้อความแสดงความสำเร็จและเปลี่ยนเส้นทาง
            $success = "ลบข้อมูลการขายและปรับปรุงสต็อกสำเร็จ!";
            header("Location: table_sellproduct.php?success=" . urlencode($success));
            exit;
        } catch (Exception $e) {
            // ยกเลิก transaction หากเกิดข้อผิดพลาด
            $pdo->rollBack();
            $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    } else {
        $error = "ไม่พบข้อมูลการขายที่ต้องการลบ.";
    }
} else {
    $error = "ไม่มี ID การขายที่ระบุ.";
}

if (isset($error)) {
    // แสดงข้อความข้อผิดพลาดและกลับไปหน้าตารางขายสินค้า
    header("Location: table_sellproduct.php?error=" . urlencode($error));
    exit;
}
?>
