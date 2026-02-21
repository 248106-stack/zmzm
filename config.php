<?php

// 1. Environment Detection
$is_localhost = (php_sapi_name() === 'cli' || $_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['REMOTE_ADDR'] === '127.0.0.1');

// 2. Configuration Settings
if ($is_localhost) {
    // XAMPP Settings
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'zamzam_inventory';

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    // InfinityFree Live Configuration
    define('DB_HOST', 'sql204.infinityfree.com');
    define('DB_USER', 'if0_41126158');
    define('DB_PASS', 'ulvaS1JDky9n'); // Updated: Changed L to l based on dashboard font
    define('DB_NAME', 'if0_41126158_zmzm');

    // Hide errors from visitors but keep them for debug if needed
    error_reporting(E_ALL);
    ini_set('display_errors', 1); // Set to 0 once everything is confirmed working
}

// 3. Database Connection
// Use the defined constants if they exist, otherwise use variables (for localhost)
$db_host = defined('DB_HOST') ? DB_HOST : $db_host;
$db_user = defined('DB_USER') ? DB_USER : $db_user;
$db_pass = defined('DB_PASS') ? DB_PASS : $db_pass;
$db_name = defined('DB_NAME') ? DB_NAME : $db_name;

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

// 4. Error Handling
if ($conn->connect_error) {
    echo "<div style='background:#fee2e2;color:#991b1b;padding:15px;border:1px solid #f87171;border-radius:8px;font-family:sans-serif;direction:rtl;text-align:right;'>";
    echo "<h3>⚠️ خطأ في الاتصال بقاعدة البيانات</h3>";
    if ($is_localhost) {
        echo "<p>يرجى التأكد من تشغيل <strong>MySQL</strong> في برنامج XAMPP.</p>";
    } else {
        echo "<p>فشل الاتصال بالسيرفر. يرجى التأكد من صحة بيانات الدخول في InfinityFree.</p>";
    }
    echo "<hr><small>Error: " . $conn->connect_error . "</small>";
    echo "</div>";
    exit;
}

// 5. Success - Set Charset
$conn->set_charset("utf8mb4");
?>