<?php
require_once 'config/config.php';

echo "Connecting...\n";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    echo "Connected.\n";

    echo "Adding photo column (blindly)...\n";
    $sql = "ALTER TABLE students ADD COLUMN photo VARCHAR(255) NULL";
    $mysqli->query($sql);
    echo "SUCCESS: Column 'photo' added.\n";

} catch (mysqli_sql_exception $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column already exists.\n";
    } else {
        echo "EXCEPTION: " . $e->getMessage() . "\n";
    }
} catch (Exception $e) {
    echo "GENERAL EXCEPTION: " . $e->getMessage() . "\n";
}
