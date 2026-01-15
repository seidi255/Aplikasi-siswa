<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "Verifying Dashboard & Reports...\n";

// 1. Verify Stats Query
echo "1. Testing Dashboard Stats Queries...\n";
$teachers = $db->query("SELECT COUNT(*) as c FROM teachers")->fetch_assoc()['c'];
echo "Teacher Count: $teachers\n";

$att = $db->query("SELECT status, COUNT(*) as c FROM attendance WHERE date = CURDATE() GROUP BY status");
echo "Attendance Today: " . $att->num_rows . " rows (categories)\n";

$points = $db->query("SELECT pr.type, SUM(pr.points) as total FROM student_points sp JOIN point_rules pr ON sp.point_rule_id = pr.id GROUP BY pr.type");
echo "Points Summary: " . $points->num_rows . " rows (types)\n";

// 2. Verify Export URLs Logic (Simulation)
echo "2. Testing Export Logic (Simulation)...\n";
// We can't easily test file download in CLI, but we can check if controllers have the methods
if (method_exists('App\Controllers\PointsController', 'export')) {
    echo "SUCCESS: PointsController::export exists.\n";
} else {
    echo "FAILED: PointsController::export missing.\n";
}

if (method_exists('App\Controllers\AttendanceController', 'export')) {
    echo "SUCCESS: AttendanceController::export exists.\n";
} else {
    echo "FAILED: AttendanceController::export missing.\n";
}

echo "Verification Done. Please manually check Charts and CSV download.\n";
