<?php
require_once 'config/config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

echo "Adding room_id to schedules...\n";
// Check if column exists
$res = $mysqli->query("SHOW COLUMNS FROM schedules LIKE 'room_id'");
if ($res->num_rows == 0) {
    $sql = "ALTER TABLE schedules ADD COLUMN room_id INT NULL AFTER class_subject_id";
    if ($mysqli->query($sql)) {
        echo "SUCCESS: Column room_id added.\n";
        // Add FK
        $fkSql = "ALTER TABLE schedules ADD CONSTRAINT fk_schedules_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL";
        if ($mysqli->query($fkSql)) {
            echo "SUCCESS: Foreign Key added.\n";
        } else {
            echo "ERROR adding FK: " . $mysqli->error . "\n";
        }
    } else {
        echo "ERROR: " . $mysqli->error . "\n";
    }
} else {
    echo "Column room_id already exists.\n";
}

$mysqli->close();
