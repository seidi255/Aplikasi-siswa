<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

$username = 'operator';
$password = 'operator123';
$role = 'admin';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$check = $db->query("SELECT * FROM users WHERE username = '$username'");
if ($check->num_rows > 0) {
    echo "User '$username' already exists.<br>";
} else {
    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    if ($stmt->execute()) {
        echo "User created successfully.<br>";
        echo "Username: <b>$username</b><br>";
        echo "Password: <b>$password</b><br>";
    } else {
        echo "Error: " . $db->error() . "<br>";
    }
}
