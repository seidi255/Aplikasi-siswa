<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Seeding Schedules...\n";

// Ensure tables exist
$db->query("CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    lesson_hour_id INT NOT NULL,
    class_subject_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lesson_hour_id) REFERENCES lesson_hours(id) ON DELETE CASCADE,
    FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id) ON DELETE CASCADE
)");

// 1. Get All Classes
$resClasses = $db->query("SELECT id, name FROM classes");
$classes = $resClasses->fetch_all(MYSQLI_ASSOC);

if (empty($classes)) {
    die("No classes found.\n");
}

// 2. Get All Subjects and Teachers
$resSubjects = $db->query("SELECT id, name FROM subjects");
$subjects = $resSubjects->fetch_all(MYSQLI_ASSOC);

$resTeachers = $db->query("SELECT id, name FROM teachers");
$teachers = $resTeachers->fetch_all(MYSQLI_ASSOC);

if (empty($subjects) || empty($teachers)) {
    die("Subjects or Teachers missing.\n");
}

// 3. Get Lesson Hours (exclude breaks if needed, or identify them)
// Assuming breaks have 'Istirahat' in name
$resHours = $db->query("SELECT id, name, start_time FROM lesson_hours WHERE name NOT LIKE '%Istirahat%' ORDER BY start_time ASC");
$hours = $resHours->fetch_all(MYSQLI_ASSOC);

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

echo "Processing " . count($classes) . " classes...\n";

foreach ($classes as $class) {
    echo "Class: " . $class['name'] . "\n";
    $classId = $class['id'];

    // A. Check assigned subjects, if few (less than 5), assign more
    $resAssigned = $db->query("SELECT id, subject_id FROM class_subjects WHERE class_id = $classId");
    $assigned = $resAssigned->fetch_all(MYSQLI_ASSOC);
    $assignedIds = array_column($assigned, 'id');
    $assignedSubjectIds = array_column($assigned, 'subject_id');

    if (count($assigned) < 5) {
        echo " - Assigning subjects...\n";
        // Assign random 8 subjects
        $randomKeys = array_rand($subjects, min(8, count($subjects)));
        if (!is_array($randomKeys))
            $randomKeys = [$randomKeys];

        foreach ($randomKeys as $k) {
            $subj = $subjects[$k];
            if (!in_array($subj['id'], $assignedSubjectIds)) {
                $teacher = $teachers[array_rand($teachers)];
                // Insert
                $stmt = $db->prepare("INSERT INTO class_subjects (class_id, subject_id, teacher_id) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $classId, $subj['id'], $teacher['id']);
                if ($stmt->execute()) {
                    $assignedIds[] = $stmt->insert_id;
                    $assignedSubjectIds[] = $subj['id'];
                }
            }
        }
    }

    // Refresh assigned IDs
    $resAssigned = $db->query("SELECT id FROM class_subjects WHERE class_id = $classId");
    $assignedIds = [];
    while ($row = $resAssigned->fetch_assoc())
        $assignedIds[] = $row['id'];

    if (empty($assignedIds))
        continue;

    // B. Generate Schedule
    // Clear existing schedule for this class to avoid duplicates
    // But we need to check via JOIN because schedules only has class_subject_id
    // Easier: clean all schedules for this class's subjects? No, that deletes shared.
    // Correct way: DELETE FROM schedules WHERE class_subject_id IN (list of this class's csIds)
    $csIdList = implode(',', $assignedIds);
    $db->query("DELETE FROM schedules WHERE class_subject_id IN ($csIdList)");

    echo " - Generating schedule...\n";
    foreach ($days as $day) {
        foreach ($hours as $h) {
            // Random chance to have empty slot (free period)
            if (rand(0, 10) > 8)
                continue;

            $csId = $assignedIds[array_rand($assignedIds)];

            // Insert
            $stmt = $db->prepare("INSERT INTO schedules (day, lesson_hour_id, class_subject_id) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $day, $h['id'], $csId);
            $stmt->execute();
        }
    }
}

echo "Done seeding schedules.\n";
