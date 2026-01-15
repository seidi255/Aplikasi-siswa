<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

$sql = "ALTER TABLE students ADD COLUMN photo VARCHAR(255) NULL AFTER phone";
echo "Attempting to add column 'photo'...\n";

try {
    if ($db->query($sql)) {
        echo "SUCCESS: Column added.\n";
    } else {
        echo "FAILED: " . $db->error() . "\n";
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}

// Check if it exists now
$result = $db->query("SHOW COLUMNS FROM students LIKE 'photo'");
if ($result->num_rows > 0) {
    echo "VERIFIED: Column 'photo' exists.\n";
} else {
    echo "VERIFIED: Column 'photo' does NOT exist.\n";
}
