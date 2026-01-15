<?php
require_once 'config/config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

echo "Creating lesson_hours table...\n";
$sql = "CREATE TABLE IF NOT EXISTS lesson_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL COMMENT 'e.g. Jam 1, Istirahat',
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($mysqli->query($sql)) {
    echo "SUCCESS: Table lesson_hours created.\n";
} else {
    echo "ERROR: " . $mysqli->error . "\n";
}

$mysqli->close();
