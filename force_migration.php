<?php
// Load config manually or define constants if fail
if (file_exists('config/config.php')) {
    require_once 'config/config.php';
}

$host = defined('DB_HOST') ? DB_HOST : 'localhost';
$user = defined('DB_USER') ? DB_USER : 'root';
$pass = defined('DB_PASS') ? DB_PASS : '';
$name = defined('DB_NAME') ? DB_NAME : 'aplikasi_siswa';

echo "Connecting to $host, user: $user, db: $name\n";

$mysqli = new mysqli($host, $user, $pass, $name);

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

// Check columns
$result = $mysqli->query("SHOW COLUMNS FROM students");
$hasPhoto = false;
while ($row = $result->fetch_assoc()) {
    echo "Column: " . $row['Field'] . "\n";
    if ($row['Field'] == 'photo') {
        $hasPhoto = true;
    }
}

if (!$hasPhoto) {
    echo "Adding 'photo' column...\n";
    $sql = "ALTER TABLE students ADD COLUMN photo VARCHAR(255) NULL AFTER phone";
    if ($mysqli->query($sql) === TRUE) {
        echo "SUCCESS: Column 'photo' added successfully.\n";
    } else {
        echo "ERROR: " . $mysqli->error . "\n";
    }
} else {
    echo "Column 'photo' already exists.\n";
}

$mysqli->close();
