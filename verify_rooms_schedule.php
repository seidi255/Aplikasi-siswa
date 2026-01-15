<?php
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/RoomModel.php';
require_once 'app/Models/ScheduleModel.php';
require_once 'config/config.php';

use App\Models\RoomModel;
use App\Models\ScheduleModel;
use App\Core\Database;

$roomModel = new RoomModel();
$scheduleModel = new ScheduleModel();
$db = new Database();

echo "Verifying Rooms and Schedule Update...\n";

// 1. Add Room
echo "1. Testing Add Room...\n";
$roomData = ['name' => 'Lab Komputer 1', 'code' => 'LAB-1'];
if ($roomModel->add($roomData)) {
    echo "SUCCESS: Room added.\n";
    $rooms = $roomModel->getAll();
    $roomId = $rooms[count($rooms) - 1]['id']; // Last added
} else {
    echo "FAILED: Add Room.\n";
    exit;
}

// Prerequisites for Schedule
$classResult = $db->query("SELECT id FROM classes LIMIT 1");
$classId = $classResult->fetch_assoc()['id'] ?? null;
$hourResult = $db->query("SELECT id FROM lesson_hours LIMIT 1");
$hourId = $hourResult->fetch_assoc()['id'] ?? null;
$csResult = $db->query("SELECT id FROM class_subjects WHERE class_id = $classId LIMIT 1");
$csId = $csResult->fetch_assoc()['id'] ?? null;

if (!$classId || !$hourId || !$csId) {
    die("FAILED: Prerequisites missing.\n");
}

// 2. Add Schedule with Room
echo "2. Testing Add Schedule with Room...\n";
$schData = [
    'day' => 'Selasa',
    'lesson_hour_id' => $hourId,
    'class_subject_id' => $csId,
    'room_id' => $roomId
];

if ($scheduleModel->add($schData)) {
    echo "SUCCESS: Schedule added with Room.\n";
} else {
    echo "FAILED: Add Schedule.\n";
    exit;
}

// 3. Verify Room in Schedule
echo "3. Verifying Room presence...\n";
$schedules = $scheduleModel->getByClass($classId);
$found = false;
foreach ($schedules as $s) {
    if ($s['room_id'] == $roomId && isset($s['room_name'])) {
        echo "SUCCESS: Room found in schedule: " . $s['room_name'] . "\n";
        $found = true;
        // Cleanup schedule
        $scheduleModel->delete($s['id']);
        break;
    }
}

if (!$found) {
    echo "FAILED: Room not linked in getByClass result.\n";
}

// Cleanup Room
$roomModel->delete($roomId);
echo "Cleanup done.\n";
