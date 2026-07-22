<?php
// เชื่อมต่อฐานข้อมูล
require_once '../db_connection.php';

if (isset($_GET['id'])) {
    $purchase_id = $_GET['id'];

    // ดึงข้อมูลการซื้อที่ต้องการลบ
    $sql_select = "SELECT * FROM purchases WHERE purchase_id = :purchase_id";
    $stmt_select = $pdo->prepare($sql_select);
    $stmt_select->bindValue(':purchase_id', $purchase_id);
    $stmt_select->execute();
    $purchase = $stmt_select->fetch();

    if ($purchase) {
        // ดึงข้อมูลจำนวนสินค้าและ product_id จากการซื้อ
        $quantity = $purchase['quantity'];
        $product_id = $purchase['product_id'];

        // อัปเดตจำนวนสินค้าในตาราง products โดยการลบจำนวนที่ซื้อ
        $sql_update_stock = "UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE product_id = :product_id";
        $stmt_update_stock = $pdo->prepare($sql_update_stock);
        $stmt_update_stock->bindValue(':quantity', $quantity);
        $stmt_update_stock->bindValue(':product_id', $product_id);
        $stmt_update_stock->execute();

        // ลบข้อมูลการซื้อจากตาราง purchases
        $sql_delete = "DELETE FROM purchases WHERE purchase_id = :purchase_id";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->bindValue(':purchase_id', $purchase_id);

        if ($stmt_delete->execute()) {
            // หากลบสำเร็จ
            header("Location: tablebuy.php?success=ลบข้อมูลการซื้อสำเร็จ");
            exit;
        } else {
            // หากเกิดข้อผิดพลาดในการลบ
            echo "เกิดข้อผิดพลาดในการลบข้อมูลการซื้อ";
        }
    } else {
        echo "ไม่พบข้อมูลการซื้อที่ต้องการลบ";
    }
} else {
    echo "ไม่พบข้อมูลที่ต้องการลบ";
}
?>
