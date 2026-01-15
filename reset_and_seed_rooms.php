<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Resetting Rooms Table...\n";

// Drop
$db->query("DROP TABLE IF EXISTS rooms");

// Create with new schema
$sql = "CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    capacity INT DEFAULT 36,
    type VARCHAR(50) DEFAULT 'Kelas',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($db->query($sql)) {
    echo "Table rooms created with new schema.\n";
} else {
    die("Error creating table: " . $db->error() . "\n");
}

// Run Seeder logic immediately
require 'seeder_rooms.php';
