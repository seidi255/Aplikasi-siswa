<?php
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/LessonHourModel.php';
require_once 'config/config.php';

use App\Models\LessonHourModel;

$model = new LessonHourModel();

// 1. Add Lesson Hour
echo "1. Testing Add Lesson Hour...\n";
$data = [
    'name' => 'Test Jam 1',
    'start_time' => '07:00:00',
    'end_time' => '07:45:00'
];

if ($model->add($data)) {
    echo "SUCCESS: Lesson Hour added.\n";
} else {
    echo "FAILED: Add failed.\n";
    exit;
}

// 2. Get All
echo "2. Testing Get All...\n";
$hours = $model->getAll();
if (count($hours) > 0) {
    echo "SUCCESS: Found " . count($hours) . " lesson hours.\n";
    $id = $hours[0]['id']; // Grab ID for update/delete
} else {
    echo "FAILED: No lesson hours found.\n";
    exit;
}

// 3. Update
echo "3. Testing Update...\n";
$updateData = [
    'name' => 'Test Jam 1 Updated',
    'start_time' => '07:15:00',
    'end_time' => '08:00:00'
];
if ($model->update($id, $updateData)) {
    echo "SUCCESS: Lesson Hour updated.\n";
} else {
    echo "FAILED: Update failed.\n";
}

// Verify Update
$updated = $model->getById($id);
if ($updated['name'] == 'Test Jam 1 Updated') {
    echo "SUCCESS: Update verified.\n";
} else {
    echo "FAILED: Update mismatch.\n";
}

// 4. Delete
echo "4. Testing Delete...\n";
if ($model->delete($id)) {
    echo "SUCCESS: Lesson Hour deleted.\n";
} else {
    echo "FAILED: Delete failed.\n";
}
