<?php
require_once 'config.php';

// 1. Truncate table to remove 'Ibrahim' and any 'admin' confusion
$conn->query("TRUNCATE TABLE users");

// 2. Insert the requested user
$username = 'Ibrahim';
$password = '123321';
$fullname = 'إبراهيم مسوده';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$hash', '$fullname', 'admin')";

if ($conn->query($sql) === TRUE) {
    echo "<h1>تم تصفير النظام وتحديث البيانات ✅</h1>";
    echo "<p>تم حذف جميع المستخدمين السابقين.</p>";
    echo "<p>المستخدم الجديد:</p>";
    echo "<ul>";
    echo "<li><b>اسم المستخدم:</b> Ibrahim</li>";
    echo "<li><b>كلمة المرور:</b> 123321</li>";
    echo "</ul>";
    echo "<br><a href='login.php' style='display:inline-block; background:#c0392b; color:#fff; padding:15px 30px; text-decoration:none; border-radius:5px; font-weight:bold;'>انتقل لصفحة الدخول</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
