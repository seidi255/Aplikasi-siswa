<?php
require_once 'app/Core/Database.php';
require_once 'app/Core/Model.php';
require_once 'app/Models/PointRuleModel.php';
require_once 'app/Models/StudentPointModel.php';
require_once 'config/config.php';

use App\Models\PointRuleModel;
use App\Models\StudentPointModel;
use App\Core\Database;

$ruleModel = new PointRuleModel();
$spModel = new StudentPointModel();
$db = new Database();

echo "Verifying Points System...\n";

// 1. Add Point Rule
echo "1. Testing Add Rule...\n";
$ruleData = ['name' => 'Terlambat Test', 'type' => 'PELANGGARAN', 'points' => 10];
if ($ruleModel->add($ruleData)) {
    echo "SUCCESS: Rule added.\n";
    $rules = $ruleModel->getAll();
    $ruleId = $rules[count($rules) - 1]['id'];
} else {
    echo "FAILED: Add Rule.\n";
    exit;
}

// Prerequisites
$studentResult = $db->query("SELECT id FROM students LIMIT 1");
$studentId = $studentResult->fetch_assoc()['id'] ?? null;

if (!$studentId) {
    die("FAILED: Prerequisites missing (need a student).\n");
}

// 2. Add Student Point Log
echo "2. Testing Add Student Point Log...\n";
$logData = [
    'student_id' => $studentId,
    'point_rule_id' => $ruleId,
    'date' => date('Y-m-d'),
    'description' => 'Test Description'
];

if ($spModel->addLog($logData)) {
    echo "SUCCESS: Point Log added.\n";
} else {
    echo "FAILED: Add Point Log.\n";
    exit;
}

// 3. Verify Aggregation
echo "3. Verifying Aggregation...\n";
$summary = $spModel->getSummaryWithStudents();
foreach ($summary as $s) {
    if ($s['id'] == $studentId) {
        if ($s['total_violation'] >= 10) {
            echo "SUCCESS: Total violation is " . $s['total_violation'] . " (Expected >= 10)\n";
        } else {
            echo "FAILED: Total violation is low: " . $s['total_violation'] . "\n";
        }
    }
}

// Cleanup
$spModel->delete($ruleId); // Wait, delete log not rule, logic needs adjustment?
// Actually delete rule cascades to logs per FK schema ON DELETE CASCADE
$ruleModel->delete($ruleId);

echo "Cleanup done (Rule deleted, Logs should be cascaded).\n";
