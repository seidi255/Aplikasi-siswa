<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

// Add new columns to classes table
$queries = [
    "ALTER TABLE classes ADD COLUMN level ENUM('10', '11', '12') NOT NULL DEFAULT '10'",
    "ALTER TABLE classes ADD COLUMN major VARCHAR(50) NOT NULL DEFAULT 'Umum'",
    "ALTER TABLE classes ADD COLUMN capacity INT NOT NULL DEFAULT 36"
];

foreach ($queries as $sql) {
    if ($db->query($sql)) {
        echo "Query executed successfully: $sql<br>";
    } else {
        echo "Error execution or column might already exist: " . $db->error() . "<br>";
    }
}
