<?php
require_once 'config/config.php';

echo "Connecting...\n";
try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die("Connect Error: " . $mysqli->connect_error);
    }
    echo "Connected.\n";

    echo "Tables:\n";
    $res = $mysqli->query("SHOW TABLES");
    while ($row = $res->fetch_array()) {
        echo "- " . $row[0] . "\n";
    }

    echo "Students Columns:\n";
    $res = $mysqli->query("SHOW COLUMNS FROM students");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } else {
        echo "Error showing columns: " . $mysqli->error . "\n";
    }

} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
