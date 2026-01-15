<?php
require_once 'app/Core/Database.php';
require_once 'config/config.php';

use App\Core\Database;

$db = new Database();

echo "Updating student_points table...\n";

// Add class_subject_id column
$sql = "ALTER TABLE student_points 
        ADD COLUMN class_subject_id INT NULL AFTER point_rule_id,
        ADD INDEX (class_subject_id)";

if ($db->query($sql)) {
    echo "Added class_subject_id column.\n";
} else {
    echo "Error or column exists: " . $db->error() . "\n";
}

// Add foreign key
$sqlFK = "ALTER TABLE student_points
          ADD CONSTRAINT fk_sp_class_subject
          FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id) ON DELETE SET NULL";

if ($db->query($sqlFK)) {
    echo "Added foreign key constraint.\n";
} else {
    echo "Error adding FK or constraint exists: " . $db->error() . "\n";
}

echo "Done.\n";
