<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

echo "Setting up data...\n";

// 1. Ensure Class
$db->query("INSERT IGNORE INTO classes (id, name) VALUES (1, 'X-RPL')");
echo "Class ensured.\n";

// 2. Ensure Subject
$db->query("INSERT IGNORE INTO subjects (id, name) VALUES (1, 'Matematika')");
echo "Subject ensured.\n";

// 3. Ensure Teacher
$db->query("INSERT IGNORE INTO teachers (id, name, nip) VALUES (1, 'Budi Santoso', '123456')");
echo "Teacher ensured.\n";

// 4. Ensure Class Subject
// Check if exists
$res = $db->query("SELECT id FROM class_subjects WHERE class_id=1 AND subject_id=1");
if ($res->num_rows == 0) {
    $db->query("INSERT INTO class_subjects (class_id, subject_id, teacher_id) VALUES (1, 1, 1)");
    echo "Class Subject created.\n";
} else {
    echo "Class Subject already exists.\n";
}

// 5. Ensure Lesson Hour
$res = $db->query("SELECT id FROM lesson_hours LIMIT 1");
if ($res->num_rows == 0) {
    $db->query("INSERT INTO lesson_hours (name, start_time, end_time) VALUES ('Jam 1', '07:00:00', '07:45:00')");
    echo "Lesson Hour created.\n";
} else {
    echo "Lesson Hour exists.\n";
}
