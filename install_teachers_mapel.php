<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

// Create teachers table
$sqlTeachers = "CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($db->query($sqlTeachers)) {
    echo "Table 'teachers' created successfully.<br>";
} else {
    echo "Error creating table 'teachers': " . $db->error() . "<br>";
}

// Create class_subjects table (Jadwal/Mapel per Kelas)
$sqlClassSubjects = "CREATE TABLE IF NOT EXISTS class_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    UNIQUE KEY unique_schedule (class_id, subject_id) -- One subject appears once per class (usually)
)";

if ($db->query($sqlClassSubjects)) {
    echo "Table 'class_subjects' created successfully.<br>";
} else {
    echo "Error creating table 'class_subjects': " . $db->error() . "<br>";
}
