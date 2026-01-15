<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

// Ensure table exists
echo "Checking Rooms Table...\n";
$sql = "CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    capacity INT DEFAULT 36,
    type VARCHAR(50) DEFAULT 'Kelas', -- Kelas, Lab, Perpustakaan, dll
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$db->query($sql);

echo "Seeding Rooms...\n";

$rooms = [
    ['Ruang 101 (X-IPA-1)', 36, 'Kelas'],
    ['Ruang 102 (X-IPA-2)', 36, 'Kelas'],
    ['Ruang 103 (X-IPS-1)', 36, 'Kelas'],
    ['Ruang 104 (X-IPS-2)', 36, 'Kelas'],
    ['Ruang 201 (XI-IPA-1)', 36, 'Kelas'],
    ['Ruang 202 (XI-IPS-1)', 36, 'Kelas'],
    ['Lab Komputer 1', 40, 'Laboratorium'],
    ['Lab Komputer 2', 40, 'Laboratorium'],
    ['Lab IPA', 40, 'Laboratorium'],
    ['Lab Bahasa', 30, 'Laboratorium'],
    ['Perpustakaan', 50, 'Umum'],
    ['Aula Utama', 200, 'Umum'],
    ['Ruang Musik', 20, 'Khusus'],
    ['Ruang Guru', 30, 'Kantor'],
    ['Ruang Kepala Sekolah', 5, 'Kantor']
];

echo "Inserting Rooms...\n";
$stmt = $db->prepare("INSERT INTO rooms (name, capacity, type) VALUES (?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $db->error() . "\n");
}

foreach ($rooms as $r) {
    // Check exist
    $chk = $db->query("SELECT id FROM rooms WHERE name = '{$r[0]}'");
    if ($chk->num_rows == 0) {
        $stmt->bind_param("sis", $r[0], $r[1], $r[2]);
        $stmt->execute();
        echo " - Added: {$r[0]}\n";
    }
}

echo "Done seeding rooms.\n";
