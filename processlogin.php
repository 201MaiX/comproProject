<?php
session_start();
include 'connectdb.php';

$username = $_POST['username'];
$password = $_POST['password'];

// ดึงข้อมูลผู้ใช้จาก DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
$stmt->execute(['username' => $username, 'password' => $password]); // เปรียบเทียบตรง ๆ
$user = $stmt->fetch();

if ($user) {
    // login สำเร็จ
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: dashboard_admin.php");
        exit();
    } else {
        header("Location: dashboard_user.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Username หรือ Password ไม่ถูกต้อง";
    header("Location: login.php");
    exit();
}
?>
