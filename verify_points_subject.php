<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/StudentModel.php';
require_once 'app/Models/ClassSubjectModel.php';
require_once 'app/Models/StudentPointModel.php';
require_once 'app/Models/PointRuleModel.php';

use App\Core\Database;
use App\Models\StudentModel;
use App\Models\ClassSubjectModel;
use App\Models\StudentPointModel;
use App\Models\PointRuleModel;

// Mock the Database property in Model since we are not using Controller
class TestModel extends App\Core\Model
{
    public function __construct()
    {
        $this->db = new Database();
    }
}

echo "Verifying Points-Subject Link...\n";

// 1. Get a student
$studentModel = new StudentModel();
$students = $studentModel->getAll();
if (empty($students)) {
    die("No students found. Run seeders first.\n");
}
$student = $students[0];
echo "Selected Student: " . $student['name'] . " (Class ID: " . $student['class_id'] . ")\n";

// 2. Get Class Subjects
$csModel = new ClassSubjectModel();
$subjects = $csModel->getByClass($student['class_id']);

if (empty($subjects)) {
    echo "No subjects assigned to this class. Assigning one for test...\n";
    // Need subject_id and teacher_id. Assuming they exist from seeders.
    // Hack: manually insert if needed, but let's assume install_teachers_mapel.php was run or data exists.
    // For now, let's try to find potential subject and teacher
    $db = new Database();
    $s = $db->query("SELECT id FROM subjects LIMIT 1")->fetch_assoc();
    $t = $db->query("SELECT id FROM teachers LIMIT 1")->fetch_assoc();

    if ($s && $t) {
        $csModel->assign($student['class_id'], $s['id'], $t['id']);
        echo "Assigned Subject ID " . $s['id'] . " to Class ID " . $student['class_id'] . "\n";
        $subjects = $csModel->getByClass($student['class_id']);
    } else {
        die("No subjects or teachers found in DB.\n");
    }
}

$targetSubject = $subjects[0];
echo "Target Subject: " . $targetSubject['subject_name'] . " (ID: " . $targetSubject['id'] . ")\n";

// 3. Get a Point Rule
$prModel = new PointRuleModel();
$rules = $prModel->getAll();
if (empty($rules)) {
    die("No point rules found.\n");
}
$rule = $rules[0];
echo "Target Rule: " . $rule['name'] . "\n";

// 4. Add Point
$spModel = new StudentPointModel();
$data = [
    'student_id' => $student['id'],
    'point_rule_id' => $rule['id'],
    'date' => date('Y-m-d'),
    'description' => 'Test Verification Point',
    'class_subject_id' => $targetSubject['id'] // Ensure this is the class_subject_id (ID of the pivot table)
];

echo "Adding point...\n";
if ($spModel->addLog($data)) {
    echo "Point added successfully.\n";
} else {
    die("Failed to add point.\n");
}

// 5. Verify
$history = $spModel->getByStudent($student['id']);
$found = false;
foreach ($history as $h) {
    if ($h['description'] === 'Test Verification Point') {
        echo "Found created point.\n";
        echo "  - Rule: " . $h['rule_name'] . "\n";
        echo "  - Subject: " . $h['subject_name'] . "\n"; // Should be populated
        echo "  - Teacher: " . $h['teacher_name'] . "\n"; // Should be populated

        if ($h['subject_name'] === $targetSubject['subject_name'] && $h['teacher_name'] === $targetSubject['teacher_name']) {
            echo "VERIFICATION SUCCESS: Subject and Teacher match.\n";
            $found = true;

            // Cleanup
            $spModel->delete($h['id']);
            echo "Cleaned up test point.\n";
        } else {
            echo "VERIFICATION FAILED: Data mismatch.\n";
            print_r($h);
        }
        break;
    }
}

if (!$found) {
    echo "VERIFICATION FAILED: Could not find the created point.\n";
}
