<?php
require_once 'config/config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

// Drop table
echo "Dropping students table...\n";
try {
    $mysqli->query("DROP TABLE IF EXISTS students");
} catch (Exception $e) {
    echo "Warning dropping table: " . $e->getMessage() . "\n";
}

// Create table
echo "Creating students table...\n";
$sql = "CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    class_id INT,
    gender ENUM('L', 'P'),
    birth_place VARCHAR(100),
    birth_date DATE,
    address TEXT,
    phone VARCHAR(20),
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
)";

try {
    if ($mysqli->query($sql)) {
        echo "SUCCESS: Table students created successfully.\n";
    } else {
        echo "ERROR: " . $mysqli->error . "\n";
    }
} catch (Exception $e) {
    echo "Exception creating table: " . $e->getMessage() . "\n";
}

$mysqli->close();
