<?php
require_once '../db_connection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $product_id = $_GET['id'];

    try {
        // ปิดการตรวจสอบ Foreign Key ชั่วคราว
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");

        // ลบสินค้าจากตาราง `products`
        $sql = "DELETE FROM products WHERE product_id = :product_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':product_id', $product_id);
        $stmt->execute();

        // เปิดการตรวจสอบ Foreign Key อีกครั้ง
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

        header("Location: table_show.php?success=ลบสินค้าสำเร็จ");
        exit;
    } catch (Exception $e) {
        // กรณีเกิดข้อผิดพลาด
        header("Location: table_show.php?error=เกิดข้อผิดพลาด: " . $e->getMessage());
        exit;
    }
} else {
    header("Location: table_show.php?error=รหัสสินค้าไม่ถูกต้อง");
    exit;
}
