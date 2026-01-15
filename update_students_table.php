<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

// Add photo column to students table
$queries = [
    "ALTER TABLE students ADD COLUMN photo VARCHAR(255) NULL AFTER phone"
];

foreach ($queries as $sql) {
    try {
        if ($db->query($sql)) {
            echo "Query executed successfully: $sql<br>";
        } else {
            // Fallback for older PHP where query returns false instead of throwing
            echo "Error execution or column might already exist: " . $db->error() . "<br>";
        }
    } catch (mysqli_sql_exception $e) {
        echo "Error (likely already exists): " . $e->getMessage() . "<br>";
    } catch (Exception $e) {
        echo "General Error: " . $e->getMessage() . "<br>";
    }
}
