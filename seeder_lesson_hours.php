<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Seeding Lesson Hours...\n";

// Ensure table exists
$sqlTable = "CREATE TABLE IF NOT EXISTS lesson_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$db->query($sqlTable);


$hours = [
    ['Jam Ke-1', '07:00', '07:45'],
    ['Jam Ke-2', '07:45', '08:30'],
    ['Jam Ke-3', '08:30', '09:15'],
    ['Istirahat 1', '09:15', '09:45'], // Break
    ['Jam Ke-4', '09:45', '10:30'],
    ['Jam Ke-5', '10:30', '11:15'],
    ['Jam Ke-6', '11:15', '12:00'],
    ['Istirahat 2 (Ishoma)', '12:00', '12:45'], // Break
    ['Jam Ke-7', '12:45', '13:30'],
    ['Jam Ke-8', '13:30', '14:15'],
    ['Jam Ke-9', '14:15', '15:00']
];

$stmt = $db->prepare("INSERT INTO lesson_hours (name, start_time, end_time) VALUES (?, ?, ?)");

foreach ($hours as $h) {
    // Check if exists
    $chk = $db->query("SELECT id FROM lesson_hours WHERE name = '{$h[0]}'");
    if ($chk->num_rows == 0) {
        $stmt->bind_param("sss", $h[0], $h[1], $h[2]);
        $stmt->execute();
        echo " - Added: {$h[0]} ({$h[1]} - {$h[2]})\n";
    }
}

echo "Done seeding lesson hours.\n";
