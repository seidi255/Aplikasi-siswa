<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

// Create Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($db->query($sql)) {
    echo "Table 'users' created successfully.<br>";
} else {
    echo "Error creating table 'users': " . $db->error() . "<br>";
}

// Seed Admin User
$username = 'admin';
$password = password_hash('password', PASSWORD_DEFAULT);

$check = $db->query("SELECT * FROM users WHERE username = '$username'");
if ($check->num_rows == 0) {
    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        echo "Admin user created (User: admin, Pass: password).<br>";
    } else {
        echo "Error creating admin user.<br>";
    }
} else {
    echo "Admin user already exists.<br>";
}
