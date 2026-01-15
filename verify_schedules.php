<?php
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/ScheduleModel.php';
require_once 'app/Models/ClassSubjectModel.php'; // Needed efficiently
require_once 'config/config.php';

use App\Models\ScheduleModel;
use App\Models\ClassSubjectModel;
use App\Core\Database;

$scheduleModel = new ScheduleModel();
$db = new Database();

// Get prerequisites: Class ID, Lesson Hour ID, Class Subject ID
echo "Fetching prerequisites...\n";
$classResult = $db->query("SELECT id FROM classes LIMIT 1");
$classId = $classResult->fetch_assoc()['id'] ?? null;

$hourResult = $db->query("SELECT id FROM lesson_hours LIMIT 1");
$hourId = $hourResult->fetch_assoc()['id'] ?? null;

$csResult = $db->query("SELECT id FROM class_subjects WHERE class_id = $classId LIMIT 1");
$csId = $csResult->fetch_assoc()['id'] ?? null;

if (!$classId || !$hourId || !$csId) {
    die("FAILED: Prerequisites missing (Class, Lesson Hour, or ClassSubject). Please create them first.\n");
}

echo "Using: Class=$classId, Hour=$hourId, ClassSubject=$csId\n";

// 1. Add Schedule
echo "1. Testing Add Schedule...\n";
$data = [
    'day' => 'Senin',
    'lesson_hour_id' => $hourId,
    'class_subject_id' => $csId
];

if ($scheduleModel->add($data)) {
    echo "SUCCESS: Schedule added.\n";
} else {
    echo "FAILED: Add schedule failed:\n";
    exit;
}

// 2. Get By Class
echo "2. Testing Get By Class...\n";
$schedules = $scheduleModel->getByClass($classId);
if (count($schedules) > 0) {
    echo "SUCCESS: Found " . count($schedules) . " schedules.\n";
    $schId = $schedules[0]['id'];
} else {
    echo "FAILED: No schedules found.\n";
    exit;
}

// 3. Delete
echo "3. Testing Delete...\n";
if ($scheduleModel->delete($schId)) {
    echo "SUCCESS: Schedule deleted.\n";
} else {
    echo "FAILED: Delete failed.\n";
}
