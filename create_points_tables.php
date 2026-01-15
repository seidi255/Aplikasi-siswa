<?php
require_once 'config/config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

// 1. Point Rules Table
echo "Creating point_rules table...\n";
$sql1 = "CREATE TABLE IF NOT EXISTS point_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'e.g. Terlambat, Juara Kelas',
    type ENUM('PRESTASI', 'PELANGGARAN') NOT NULL,
    points INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($mysqli->query($sql1)) {
    echo "SUCCESS: Table point_rules created.\n";
} else {
    echo "ERROR point_rules: " . $mysqli->error . "\n";
}

// 2. Student Points Table
echo "Creating student_points table...\n";
$sql2 = "CREATE TABLE IF NOT EXISTS student_points (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    point_rule_id INT NOT NULL,
    date DATE NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (point_rule_id) REFERENCES point_rules(id) ON DELETE CASCADE
)";

if ($mysqli->query($sql2)) {
    echo "SUCCESS: Table student_points created.\n";
} else {
    echo "ERROR student_points: " . $mysqli->error . "\n";
}

$mysqli->close();
