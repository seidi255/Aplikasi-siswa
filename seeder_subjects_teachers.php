<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Seeding Subjects and Teachers...\n";

// 1. Subjects
$subjects = [
    'Matematika Wajib',
    'Matematika Peminatan',
    'Bahasa Indonesia',
    'Bahasa Inggris',
    'Fisika',
    'Kimia',
    'Biologi',
    'Sejarah Indonesia',
    'Sejarah Peminatan',
    'Geografi',
    'Ekonomi',
    'Sosiologi',
    'Pendidikan Agama Islam',
    'PPKn',
    'PJOK',
    'Seni Budaya',
    'Prakarya dan Kewirausahaan',
    'Informatika'
];

echo "Inserting Subjects...\n";
$stmt = $db->prepare("INSERT INTO subjects (name) VALUES (?)");
foreach ($subjects as $s) {
    // Check exist
    $chk = $db->query("SELECT id FROM subjects WHERE name = '$s'");
    if ($chk->num_rows == 0) {
        $stmt->bind_param("s", $s);
        $stmt->execute();
        echo " - Added: $s\n";
    }
}

// 2. Teachers
$teachers = [
    ['198001012005011001', 'Budi Santoso, S.Pd', '081234567890'],
    ['198102022005012002', 'Siti Aminah, M.Pd', '081234567891'],
    ['198203032005011003', 'Rudi Hartono, S.Si', '081234567892'],
    ['198304042005012004', 'Dewi Lestari, S.Pd', '081234567893'],
    ['198405052005011005', 'Agus Setiawan, M.Kom', '081234567894'],
    ['198506062005012006', 'Rina Wati, S.Pd', '081234567895'],
    ['198607072005011007', 'Eko Prasetyo, S.Pd', '081234567896'],
    ['198708082005012008', 'Sri Wahyuni, M.Pd', '081234567897'],
    ['198809092005011009', 'Hendra Gunawan, S.Or', '081234567898'],
    ['198910102005012010', 'Maya Sari, S.Pd', '081234567899'],
];

echo "Inserting Teachers...\n";
$stmt2 = $db->prepare("INSERT INTO teachers (nip, name, phone) VALUES (?, ?, ?)");
foreach ($teachers as $t) {
    $chk = $db->query("SELECT id FROM teachers WHERE nip = '{$t[0]}'");
    if ($chk->num_rows == 0) {
        $stmt2->bind_param("sss", $t[0], $t[1], $t[2]);
        $stmt2->execute();
        echo " - Added: {$t[1]}\n";
    }
}

echo "Done seeding.\n";
