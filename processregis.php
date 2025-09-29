<?php
include 'connectdb.php'; // เชื่อม DB

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password']; // ไม่ hash

// ตรวจสอบซ้ำ
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
$stmt->execute(['username' => $username, 'email' => $email]);

if ($stmt->rowCount() > 0) {
    die("Username หรือ Email นี้มีคนใช้แล้ว");
}

// Insert ข้อมูล
$stmt = $pdo->prepare("INSERT INTO users (username, email, password) 
                       VALUES (:username, :email, :password)");
$result = $stmt->execute([
    'username' => $username,
    'email' => $email,
    'password' => $password, // เก็บตรง ๆ
]);

if ($result) {
    header("Location: login.php"); // กลับหน้า login
    exit();
} else {
    echo "เกิดข้อผิดพลาดในการสมัครสมาชิก";
}
?>
