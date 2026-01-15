<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Seeding Students...\n";

// 1. Get Classes
$res = $db->query("SELECT id, name FROM classes");
$classes = [];
while ($row = $res->fetch_assoc()) {
    $classes[] = $row['id'];
}

if (empty($classes)) {
    die("No classes found. Please seed classes first.\n");
}

// 2. Dummy Names
$firstNames = ['Adi', 'Budi', 'Cici', 'Dedi', 'Euis', 'Feri', 'Gina', 'Hadi', 'Indah', 'Joko', 'Kiki', 'Lina', 'Mudi', 'Nani', 'Oki', 'Pari', 'Qila', 'Rudi', 'Siti', 'Tono'];
$lastNames = ['Saputra', 'Wibowo', 'Lestari', 'Hidayat', 'Kusuma', 'Pratama', 'Santoso', 'Wijaya', 'Utami', 'Nugroho'];

$students = [];
$nisStart = 20260001;

// Generate 5 students for each class
foreach ($classes as $classId) {
    for ($i = 0; $i < 5; $i++) {
        $fName = $firstNames[array_rand($firstNames)];
        $lName = $lastNames[array_rand($lastNames)];
        $name = "$fName $lName";
        $nis = $nisStart++;
        $gender = rand(0, 1) ? 'L' : 'P';

        $students[] = [
            'nis' => $nis,
            'name' => $name,
            'class_id' => $classId,
            'gender' => $gender,
            'birth_place' => 'Jakarta',
            'birth_date' => '2008-01-01'
        ];
    }
}

echo "Inserting " . count($students) . " students...\n";

$stmt = $db->prepare("INSERT INTO students (nis, name, class_id, gender, birth_place, birth_date) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $db->error() . "\n");
}

foreach ($students as $s) {
    // Check exist
    $chk = $db->query("SELECT id FROM students WHERE nis = '{$s['nis']}'");
    if ($chk->num_rows == 0) {
        $stmt->bind_param("ssisss", $s['nis'], $s['name'], $s['class_id'], $s['gender'], $s['birth_place'], $s['birth_date']);
        $stmt->execute();
        echo ".";
    }
}

echo "\nDone seeding students.\n";
