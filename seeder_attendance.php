<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

$db = new Database();

// Ensure table exists
$sql = "CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Hadir', 'Izin', 'Sakit', 'Alpha') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, date)
)";
$db->query($sql);

echo "Seeding Attendance...\n";

// Get Students
$res = $db->query("SELECT id, class_id FROM students");
$students = $res->fetch_all(MYSQLI_ASSOC);

if (empty($students)) {
    die("No students found. Seed students first.\n");
}

$statuses = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
$dates = [];
// Last 7 days
for ($i = 0; $i < 7; $i++) {
    $dates[] = date('Y-m-d', strtotime("-$i days"));
}

$stmt = $db->prepare("INSERT IGNORE INTO attendance (student_id, class_id, date, status) VALUES (?, ?, ?, ?)");

$count = 0;
foreach ($dates as $date) {
    // Skip weekends if needed, but for dummy data it's fine
    $dayOfWeek = date('N', strtotime($date));
    if ($dayOfWeek >= 6)
        continue; // Skip Sat/Sun

    foreach ($students as $s) {
        // 90% Hadir, 10% others
        $rand = rand(1, 100);
        if ($rand <= 90) {
            $status = 'Hadir';
        } else {
            $status = $statuses[rand(1, 3)];
        }

        $stmt->bind_param("iiss", $s['id'], $s['class_id'], $date, $status);
        $stmt->execute();
        $count++;
    }
}

echo "Added $count attendance records.\n";
