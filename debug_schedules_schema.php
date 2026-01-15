<?php
require_once 'config/config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

echo "Columns in schedules table:\n";
$result = $mysqli->query("SHOW COLUMNS FROM schedules");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error showing columns: " . $mysqli->error . "\n";
}

echo "\nColumns in rooms table:\n";
$result = $mysqli->query("SHOW COLUMNS FROM rooms");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . "\n";
    }
}
