<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Seeding Point Rules & Data...\n";

// 1. Seed Rules
$rules = [
    ['Terlambat Datang', 'PELANGGARAN', 5],
    ['Tidak Mengerjakan PR', 'PELANGGARAN', 10],
    ['Ribut di Kelas', 'PELANGGARAN', 5],
    ['Bolos Pelajaran', 'PELANGGARAN', 20],
    ['Merokok', 'PELANGGARAN', 50],
    ['Berkelahi', 'PELANGGARAN', 75],
    ['Juara 1 Kelas', 'PRESTASI', 50],
    ['Juara Lomba Eksternal', 'PRESTASI', 100],
    ['Petugas Upacara', 'PRESTASI', 10],
    ['Aktif Bertanya', 'PRESTASI', 5],
    ['Membantu Guru', 'PRESTASI', 10]
];

echo "Checking Rules...\n";
$stmtRule = $db->prepare("INSERT INTO point_rules (name, type, points) VALUES (?, ?, ?)");
foreach ($rules as $r) {
    $chk = $db->query("SELECT id FROM point_rules WHERE name = '{$r[0]}'");
    if ($chk->num_rows == 0) {
        $stmtRule->bind_param("ssi", $r[0], $r[1], $r[2]);
        $stmtRule->execute();
        echo " - Added Rule: {$r[0]}\n";
    }
}

// 2. Seed Student Points
// Get Students
$resStudents = $db->query("SELECT id, class_id FROM students");
$students = $resStudents->fetch_all(MYSQLI_ASSOC);

if (empty($students)) {
    die("No students found. Seed students first.\n");
}

// Get Rules
$resRules = $db->query("SELECT id, type FROM point_rules");
$allRules = $resRules->fetch_all(MYSQLI_ASSOC);

echo "Assigning points to students...\n";
$stmtPoint = $db->prepare("INSERT INTO student_points (student_id, point_rule_id, date, description, class_subject_id) VALUES (?, ?, ?, ?, ?)");

$count = 0;
foreach ($students as $s) {
    // 60% chance to have entries
    if (rand(0, 10) > 4) {
        // Add 1-3 entries
        $num = rand(1, 3);
        for ($i = 0; $i < $num; $i++) {
            $rule = $allRules[array_rand($allRules)];
            $date = date('Y-m-d', strtotime('-' . rand(0, 30) . ' days'));
            $desc = "Dummy data " . rand(100, 999);

            // Link to subject? (Only if class_subjects exist for this student's class)
            $csId = null;
            if (rand(0, 1)) { // 50% chance
                $resCS = $db->query("SELECT id FROM class_subjects WHERE class_id = {$s['class_id']}");
                if ($resCS->num_rows > 0) {
                    $csAll = $resCS->fetch_all(MYSQLI_ASSOC);
                    $csId = $csAll[array_rand($csAll)]['id'];
                }
            }

            $stmtPoint->bind_param("iisss", $s['id'], $rule['id'], $date, $desc, $csId);
            $stmtPoint->execute();
            $count++;
        }
    }
}

echo "Added $count point entries.\n";
