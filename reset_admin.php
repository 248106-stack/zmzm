<?php
require_once 'config.php';

$username = 'Ibrahim';
$password = '123321';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = '$hash', username = '$username' WHERE role = 'admin'";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "<h1>تم تحديث بيانات المدير بنجاح ✅</h1>";
        echo "<p>المستخدم الجديد: <b>Ibrahim</b></p>";
        echo "<p>كلمة المرور: <b>123321</b></p>";
    } else {
        // If row wasn't found, insert it
        $sql_insert = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$hash', 'إبراهيم مسوده', 'admin')";
        if ($conn->query($sql_insert) === TRUE) {
            echo "<h1>تم إنشاء حساب المدير بنجاح ✅</h1>";
            echo "<p>المستخدم: <b>Ibrahim</b></p>";
            echo "<p>كلمة المرور: <b>123321</b></p>";
        } else {
            echo "Error creating user: " . $conn->error;
        }
    }
    echo "<br><br><a href='login.php' style='font-size:1.5rem; background:#333; color:#fff; padding:10px 20px; text-decoration:none; border-radius:5px;'>الذهاب لصفحة الدخول</a>";
} else {
    echo "Error updating password: " . $conn->error;
}
?>
