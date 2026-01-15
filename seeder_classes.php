<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();
echo "Seeding Classes...\n";

$classes = [
    ['X IPA 1', '10', 'IPA', 30],
    ['X IPA 2', '10', 'IPA', 30],
    ['X IPS 1', '10', 'IPS', 32],
    ['X IPS 2', '10', 'IPS', 32],
    ['XI IPA 1', '11', 'IPA', 30],
    ['XI IPS 1', '11', 'IPS', 30],
    ['XII IPA 1', '12', 'IPA', 28],
    ['XII IPS 1', '12', 'IPS', 28],
];

$stmt = $db->prepare("INSERT INTO classes (name, level, major, capacity) VALUES (?, ?, ?, ?)");

$count = 0;
foreach ($classes as $c) {
    // Check if exists
    $check = $db->query("SELECT id FROM classes WHERE name = '" . $c[0] . "'");
    if ($check->num_rows == 0) {
        $stmt->bind_param("sssi", $c[0], $c[1], $c[2], $c[3]);
        if ($stmt->execute()) {
            echo "Inserted: " . $c[0] . "\n";
            $count++;
        } else {
            echo "Error inserting " . $c[0] . ": " . $stmt->error . "\n";
        }
    } else {
        echo "Skipped (Exists): " . $c[0] . "\n";
    }
}

echo "Done. Inserted $count classes.\n";
