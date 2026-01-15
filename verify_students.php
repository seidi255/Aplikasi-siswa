<?php
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/StudentModel.php';
require_once 'config/config.php';

use App\Models\StudentModel;
use App\Core\Database;

$db = new Database();
// Get a valid class ID
$classResult = $db->query("SELECT id FROM classes LIMIT 1");
if ($classResult->num_rows == 0) {
    die("FAILED: No classes found. Please create a class first.\n");
}
$classId = $classResult->fetch_assoc()['id'];
echo "Using Class ID: $classId\n";

$model = new StudentModel();

// 1. Add Student
echo "1. Testing Add Student...\n";
$data = [
    'nis' => 'TEST002', // Changed NIS to avoid duplicate if previous one partially succeeded
    'name' => 'Test Student 2',
    'class_id' => $classId,
    'gender' => 'L',
    'address' => 'Test Address',
    'photo' => 'test_photo.jpg'
];

try {
    if ($model->add($data)) {
        echo "SUCCESS: Student added.\n";
    } else {
        echo "FAILED: Student add failed. Check DB logs.\n";
        exit;
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    exit;
}

// 2. Get Student by ID
echo "2. Testing Get Student...\n";
$result = $db->query("SELECT * FROM students WHERE nis = 'TEST002'");
$student = $result->fetch_assoc();

if ($student) {
    echo "SUCCESS: Student found. ID: " . $student['id'] . "\n";
} else {
    echo "FAILED: Student not found.\n";
    exit;
}

// 3. Update Student
echo "3. Testing Update Student...\n";
$updateData = [
    'nis' => 'TEST002',
    'name' => 'Test Student Updated',
    'class_id' => $classId,
    'gender' => 'P',
    'address' => 'New Address',
    'photo' => 'new_photo.jpg'
];
if ($model->update($student['id'], $updateData)) {
    echo "SUCCESS: Student updated.\n";
} else {
    echo "FAILED: Student update failed.\n";
}

// Verify update
$updatedStudent = $model->getById($student['id']);
if ($updatedStudent['name'] == 'Test Student Updated' && $updatedStudent['photo'] == 'new_photo.jpg') {
    echo "SUCCESS: Update verified.\n";
} else {
    echo "FAILED: Update data mismatch. Name: " . $updatedStudent['name'] . "\n";
}

// 4. Test Filter
echo "4. Testing Filter (Class ID)...\n";
$students = $model->getAll(10, 0, '', $classId);
if (count($students) > 0) {
    echo "SUCCESS: Filter returned " . count($students) . " students.\n";
} else {
    echo "WARNING: Filter returned 0 students.\n";
}

// 5. Delete Student
echo "5. Testing Delete Student...\n";
if ($model->delete($student['id'])) {
    echo "SUCCESS: Student deleted.\n";
} else {
    echo "FAILED: Student delete failed.\n";
}
