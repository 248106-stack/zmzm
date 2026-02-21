<?php
/** @var mysqli $conn */
require_once 'config.php';

// Ensure $conn is actually an object
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("<h1 style='color:red;'>خطأ: لم يتم العثور على كائن الاتصال بقاعدة البيانات.</h1><p>تأكد من إعداد <b>config.php</b> بشكل صحيح.</p>");
}

$username = 'zmzm';
$password = 'zmzm123';
$fullname = 'مستخدم عادي - زمزم';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Check if user already exists to avoid duplicate entry errors
$check = $conn->query("SELECT id FROM users WHERE username = '$username'");
if ($check && $check->num_rows > 0) {
    echo "<h1 style='color:orange;'>تنبيه: المستخدم موجود مسبقاً! ⚠️</h1>";
    echo "<p>يمكنك استخدامه الآن لتسجيل الدخول.</p>";
} else {
    $sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$hash', '$fullname', 'user')";

    if ($conn->query($sql) === TRUE) {
        echo "<h1 style='color:green;'>تم إضافة المستخدم العادي بنجاح ✅</h1>";
    } else {
        echo "<h1 style='color:red;'>خطأ في إضافة المستخدم:</h1>";
        echo "<p style='background:#fde8e8; padding:10px; border:1px solid #f8b4b4; color:#9b1c1c; font-family:monospace;'>" . htmlspecialchars($conn->error) . "</p>";
        echo "<p>إذا كانت المشكلة 'Table not found'، يرجى تشغيل ملف <a href='setup_db.php'>التهيئة (setup_db.php)</a> أولاً.</p>";
    }
}

echo "<hr>";
echo "<h3>معلومات الحساب الجديد:</h3>";
echo "<ul>";
echo "<li><b>اسم المستخدم:</b> $username</li>";
echo "<li><b>كلمة المرور:</b> $password</li>";
echo "</ul>";
echo "<br><a href='login.php' style='display:inline-block; background:#dc2626; color:#fff; padding:12px 25px; text-decoration:none; border-radius:10px; font-weight:bold; box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);'>انتقل لصفحة الدخول</a>";
?>