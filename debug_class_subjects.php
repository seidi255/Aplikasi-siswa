<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

// Check if classes exist
$classes = $db->query("SELECT count(*) as c FROM classes")->fetch_assoc()['c'];
echo "Total Classes: $classes\n";

// Check if class_subjects exist
$cs = $db->query("SELECT count(*) as c FROM class_subjects")->fetch_assoc()['c'];
echo "Total Class Subjects: $cs\n";

// Check a sample class
if ($classes > 0) {
    $cId = $db->query("SELECT id FROM classes LIMIT 1")->fetch_assoc()['id'];
    $csCount = $db->query("SELECT count(*) as c FROM class_subjects WHERE class_id = $cId")->fetch_assoc()['c'];
    echo "Subjects in Class ID $cId: $csCount\n";
}
