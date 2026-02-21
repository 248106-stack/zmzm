<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connect to MySQL (no database selected yet)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$dbname = 'zamzam_inventory';
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Using database '$dbname'...<br>";
    $conn->select_db($dbname);
} else {
    die("Error creating database: " . $conn->error);
}

// Read SQL file
$sqlFile = 'database.sql';
if (file_exists($sqlFile)) {
    $sqlContent = file_get_contents($sqlFile);

    // Split SQL by semicolon
    $queries = explode(';', $sqlContent);

    echo "Creating tables...<br>";
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if ($conn->query($query) === TRUE) {
                // Success
            } else {
                echo "Error executing query: " . $conn->error . "<br>";
            }
        }
    }
    echo "<h2 style='color:green'>تم إنشاء قاعدة البيانات والجداول بنجاح! ✅</h2>";
    echo "<a href='index.php' style='font-size:1.5rem;'>اضغط هنا للدخول للموقع</a>";
} else {
    echo "Error: database.sql file not found.";
}

$conn->close();
?>
