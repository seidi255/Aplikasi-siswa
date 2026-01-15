<?php

namespace App\Models;

use App\Core\Model;

class StudentPointModel extends Model
{
    public function addLog($data)
    {
        $classSubjectId = !empty($data['class_subject_id']) ? $data['class_subject_id'] : null;
        $stmt = $this->db->prepare("INSERT INTO student_points (student_id, point_rule_id, date, description, class_subject_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iissi", $data['student_id'], $data['point_rule_id'], $data['date'], $data['description'], $classSubjectId);
        return $stmt->execute();
    }

    public function getByStudent($studentId)
    {
        // Get logs for a student
        $sql = "SELECT sp.*, pr.name as rule_name, pr.type, pr.points,
                       s.name as subject_name, t.name as teacher_name
                FROM student_points sp
                JOIN point_rules pr ON sp.point_rule_id = pr.id
                LEFT JOIN class_subjects cs ON sp.class_subject_id = cs.id
                LEFT JOIN subjects s ON cs.subject_id = s.id
                LEFT JOIN teachers t ON cs.teacher_id = t.id
                WHERE sp.student_id = ?
                ORDER BY sp.date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getSummaryWithStudents($classId = null)
    {
        // Get student list with total points (Prestasi & Pelanggaran distinct)
        // Adjust the join and group by logic
        $sql = "SELECT s.id, s.name, s.nis, c.name as class_name,
                    COALESCE(SUM(CASE WHEN pr.type = 'PELANGGARAN' THEN pr.points ELSE 0 END), 0) as total_violation,
                    COALESCE(SUM(CASE WHEN pr.type = 'PRESTASI' THEN pr.points ELSE 0 END), 0) as total_achievement
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN student_points sp ON s.id = sp.student_id
                LEFT JOIN point_rules pr ON sp.point_rule_id = pr.id
                WHERE 1=1";

        if ($classId) {
            $sql .= " AND s.class_id = " . (int) $classId;
        }

        $sql .= " GROUP BY s.id ORDER BY total_violation DESC, s.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getDetailsByType($classId, $type)
    {
        $sql = "SELECT sp.date, sp.description, 
                       s.name as student_name, s.nis,
                       pr.name as rule_name, pr.points,
                       subj.name as subject_name
                FROM student_points sp
                JOIN students s ON sp.student_id = s.id
                JOIN point_rules pr ON sp.point_rule_id = pr.id
                LEFT JOIN class_subjects cs ON sp.class_subject_id = cs.id
                LEFT JOIN subjects subj ON cs.subject_id = subj.id
                WHERE pr.type = ? AND s.class_id = ?
                ORDER BY sp.date DESC, s.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $type, $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
