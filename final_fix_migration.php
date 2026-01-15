<?php
require_once 'config/config.php';

echo "Connecting...\n";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enable exceptions

try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    echo "Connected.\n";

    echo "Adding photo column...\n";
    $sql = "ALTER TABLE students ADD COLUMN photo VARCHAR(255) NULL AFTER phone";
    $mysqli->query($sql);
    echo "SUCCESS: Column 'photo' added.\n";

} catch (mysqli_sql_exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    // Check if it says duplicate column name
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column already exists (safe ignore).\n";
    }
} catch (Exception $e) {
    echo "GENERAL EXCEPTION: " . $e->getMessage() . "\n";
}
