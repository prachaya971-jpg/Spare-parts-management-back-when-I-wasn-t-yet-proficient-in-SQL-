<?php
// Database connection settings
$host = 'localhost';     // ชื่อโฮสต์
$dbname = 'stock_management'; // ชื่อฐานข้อมูล
$username = 'root'; // ชื่อผู้ใช้
$password = ''; // รหัสผ่าน

try {
    // สร้างการเชื่อมต่อฐานข้อมูลด้วย PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // ตั้งโหมดข้อผิดพลาดให้เป็น Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ตรวจสอบการเชื่อมต่อสำเร็จ
    // echo "เชื่อมต่อฐานข้อมูลสำเร็จ!";
} catch (PDOException $e) {
    // กรณีเกิดข้อผิดพลาด
    die("ไม่สามารถเชื่อมต่อฐานข้อมูลได้: " . $e->getMessage());
}
?>
