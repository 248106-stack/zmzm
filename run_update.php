<?php
require_once 'config.php';

$sqlFile = 'update_db.sql';
if (file_exists($sqlFile)) {
    $sqlContent = file_get_contents($sqlFile);
    $queries = explode(';', $sqlContent);

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $conn->query($query);
        }
    }
    echo "Database updated successfully with Users table.";
}
?>
