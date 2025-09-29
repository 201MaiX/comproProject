<?php
$dsn = "mysql:host=localhost;dbname=compro;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    // ตั้งค่าให้ PDO แสดงข้อผิดพลาดแบบ Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully with PDO";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
