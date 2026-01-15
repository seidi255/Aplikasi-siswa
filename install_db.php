<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

// Create Classes Table
$sql = "CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($db->query($sql)) {
    echo "Table 'classes' created successfully.<br>";
} else {
    echo "Error creating table 'classes'.<br>";
}

// Create Subjects Table
$sql = "CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
)";
if ($db->query($sql)) {
    echo "Table 'subjects' created successfully.<br>";
} else {
    echo "Error creating table 'subjects'.<br>";
}

// Create Students Table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    class_id INT,
    address TEXT,
    gender ENUM('L', 'P'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
)";
if ($db->query($sql)) {
    echo "Table 'students' created successfully.<br>";
} else {
    echo "Error creating table 'students'.<br>";
}

echo "Database installation complete.";
