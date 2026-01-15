<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

echo "STARTING FULL RESET AND SEED...\n";

try {
    $db->query("SET FOREIGN_KEY_CHECKS = 0");

    // 1. Drop dependent table
    echo "1. Dropping student_points...\n";
    $db->query("DROP TABLE IF EXISTS student_points");

    // 2. Drop students table
    echo "2. Dropping students...\n";
    $db->query("DROP TABLE IF EXISTS students");

    // 3. Create students table
    echo "3. Creating students table...\n";
    $sqlStudents = "CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nis VARCHAR(20) NOT NULL UNIQUE,
        name VARCHAR(100) NOT NULL,
        class_id INT,
        gender ENUM('L', 'P'),
        birth_place VARCHAR(100),
        birth_date DATE,
        address TEXT,
        phone VARCHAR(20),
        photo VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
    )";
    if (!$db->query($sqlStudents)) {
        throw new Exception("Failed to create students: " . $db->error());
    }

    // 4. Create student_points table (Original)
    echo "4. Creating student_points table...\n";
    $sqlPoints = "CREATE TABLE IF NOT EXISTS student_points (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        point_rule_id INT NOT NULL,
        date DATE NOT NULL,
        description TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (point_rule_id) REFERENCES point_rules(id) ON DELETE CASCADE
    )";
    if (!$db->query($sqlPoints)) {
        throw new Exception("Failed to create student_points: " . $db->error());
    }

    // 5. Apply student_points update (add class_subject_id)
    echo "5. Updating student_points schema...\n";
    $sqlUpdate = "ALTER TABLE student_points 
                  ADD COLUMN class_subject_id INT NULL AFTER point_rule_id,
                  ADD INDEX (class_subject_id)";
    $db->query($sqlUpdate); // Ignore if exists/fails, or check error

    $sqlFK = "ALTER TABLE student_points
              ADD CONSTRAINT fk_sp_class_subject
              FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id) ON DELETE SET NULL";
    $db->query($sqlFK);

    echo "Tables reset successfully.\n";
    $db->query("SET FOREIGN_KEY_CHECKS = 1");

} catch (Exception $e) {
    die("FATAL ERROR: " . $e->getMessage() . "\n");
}

// 6. Run Seeder
echo "6. Running Student Seeder...\n";
// Include the seeder logic directly or via include, but careful with db connection variable
// Let's just execute the logic here to be safe and use same DB connection
// Copying logic from seeder_students.php

// Get Classes
$res = $db->query("SELECT id, name FROM classes");
$classes = [];
while ($row = $res->fetch_assoc()) {
    $classes[] = $row['id'];
}

if (empty($classes)) {
    echo "No classes found. Skipping student seeding.\n";
} else {
    $firstNames = ['Adi', 'Budi', 'Cici', 'Dedi', 'Euis', 'Feri', 'Gina', 'Hadi', 'Indah', 'Joko', 'Kiki', 'Lina', 'Mudi', 'Nani', 'Oki', 'Pari', 'Qila', 'Rudi', 'Siti', 'Tono'];
    $lastNames = ['Saputra', 'Wibowo', 'Lestari', 'Hidayat', 'Kusuma', 'Pratama', 'Santoso', 'Wijaya', 'Utami', 'Nugroho'];

    $students = [];
    $nisStart = 20260001;

    foreach ($classes as $classId) {
        for ($i = 0; $i < 5; $i++) {
            $fName = $firstNames[array_rand($firstNames)];
            $lName = $lastNames[array_rand($lastNames)];
            $name = "$fName $lName";
            $nis = $nisStart++;
            $gender = rand(0, 1) ? 'L' : 'P';

            $students[] = [
                'nis' => $nis,
                'name' => $name,
                'class_id' => $classId,
                'gender' => $gender,
                'birth_place' => 'Jakarta',
                'birth_date' => '2008-01-01'
            ];
        }
    }

    echo "Inserting " . count($students) . " students...\n";
    $stmt = $db->prepare("INSERT INTO students (nis, name, class_id, gender, birth_place, birth_date) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $db->error() . "\n");
    }

    foreach ($students as $s) {
        $chk = $db->query("SELECT id FROM students WHERE nis = '{$s['nis']}'");
        if ($chk->num_rows == 0) {
            $stmt->bind_param("ssisss", $s['nis'], $s['name'], $s['class_id'], $s['gender'], $s['birth_place'], $s['birth_date']);
            $stmt->execute();
            echo ".";
        }
    }
    echo "\nDone seeding.\n";
}
