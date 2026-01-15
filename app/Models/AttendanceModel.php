<?php

namespace App\Models;

use App\Core\Model;

class AttendanceModel extends Model
{
    public function getByClassAndDate($classId, $date)
    {
        $stmt = $this->db->prepare("SELECT s.id, a.status, s.name as student_name, s.nis 
                                    FROM students s 
                                    LEFT JOIN attendance a ON s.id = a.student_id AND a.date = ? 
                                    WHERE s.class_id = ? 
                                    ORDER BY s.name ASC");
        $stmt->bind_param("si", $date, $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function saveBulk($classId, $date, $attendanceData)
    {
        // $attendanceData is array [student_id => status]
        // First delete existing for this class & date to handle updates easily (or use ON DUPLICATE KEY UPDATE)
        // For simplicity, we can use ON DUPLICATE KEY UPDATE logic manually or loop insert/update.
        // Let's use INSERT ... ON DUPLICATE KEY UPDATE

        $sql = "INSERT INTO attendance (student_id, class_id, date, status) VALUES (?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE status = VALUES(status)";

        $stmt = $this->db->prepare($sql);

        foreach ($attendanceData as $studentId => $status) {
            if ($studentId <= 0)
                continue; // Skip invalid IDs
            $stmt->bind_param("iiss", $studentId, $classId, $date, $status);
            if (!$stmt->execute()) {
                return false;
            }
        }
        return true;
    }

    public function getReport($classId, $month, $year)
    {
        // Get all dates in this month where attendance exists
        // This is complex. For now, let's just get raw data and pivot in PHP or View
        // Or simpler: Get aggregate counts per student

        $stmt = $this->db->prepare("SELECT 
                                        s.id, s.name, s.nis,
                                        SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                                        SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) as izin,
                                        SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                                        SUM(CASE WHEN a.status = 'Alpha' THEN 1 ELSE 0 END) as alpha
                                    FROM students s
                                    LEFT JOIN attendance a ON s.id = a.student_id 
                                        AND MONTH(a.date) = ? AND YEAR(a.date) = ?
                                    WHERE s.class_id = ?
                                    GROUP BY s.id
                                    ORDER BY s.name ASC");
        $stmt->bind_param("iii", $month, $year, $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
