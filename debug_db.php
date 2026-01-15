<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

echo "--- Students Table Schema ---\n";
$result = $db->query("DESCRIBE students");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}

echo "\n--- Classes ---\n";
$result = $db->query("SELECT * FROM classes LIMIT 5");
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " Name: " . $row['name'] . "\n";
}
