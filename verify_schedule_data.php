<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/ScheduleModel.php';

use App\Core\Database;
use App\Models\ScheduleModel;

$db = new Database();
$model = new ScheduleModel();

// Get first class
$class = $db->query("SELECT id, name FROM classes LIMIT 1")->fetch_assoc();
echo "Checking Schedule for Class: " . $class['name'] . "\n";

$schedule = $model->getByClass($class['id']);

if (empty($schedule)) {
    echo "No schedule found for this class.\n";
} else {
    echo "Found " . count($schedule) . " entries.\n";
    foreach ($schedule as $s) {
        echo "{$s['day']} - {$s['start_time']} : {$s['subject_name']} ({$s['teacher_name']})\n";
    }
}
