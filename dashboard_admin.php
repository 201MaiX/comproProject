<?php
session_start();

// เช็คว่า login หรือยัง
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// เช็ค role ว่าเป็น admin หรือไม่
if ($_SESSION['role'] != 'admin') {
    die("คุณไม่มีสิทธิ์เข้าหน้านี้");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { background-color: #333; color: white; padding: 10px; }
        .container { padding: 20px; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <p>สวัสดี, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></p>
    </div>
    <div class="container">
        <h2>จัดการระบบผู้ใช้</h2>
        <ul>
            <li><a href="view_users.php">ดูผู้ใช้ทั้งหมด</a></li>
            <li><a href="add_user.php">เพิ่มผู้ใช้ใหม่</a></li>
            <li><a href="edit_user.php">แก้ไขผู้ใช้</a></li>
        </ul>
    </div>
</body>
</html>
