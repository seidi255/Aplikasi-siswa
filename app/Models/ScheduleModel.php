<?php

namespace App\Models;

use App\Core\Model;

class ScheduleModel extends Model
{
    public function getByClass($classId)
    {
        // Get schedule for a specific class
        // We need to join lesson_hours to order them
        $sql = "SELECT s.*, 
                       lh.name as period_name, lh.start_time, lh.end_time,
                       subj.name as subject_name,
                       t.name as teacher_name
                FROM schedules s
                JOIN lesson_hours lh ON s.lesson_hour_id = lh.id
                JOIN class_subjects cs ON s.class_subject_id = cs.id
                JOIN subjects subj ON cs.subject_id = subj.id
                JOIN teachers t ON cs.teacher_id = t.id
                WHERE cs.class_id = ?
                ORDER BY FIELD(s.day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), lh.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getOccupiedSlot($classId, $day, $lessonHourId)
    {
        // Check if a slot is already occupied for this class
        // Use JOIN to filter by class_id via class_subjects
        $sql = "SELECT s.id FROM schedules s
                JOIN class_subjects cs ON s.class_subject_id = cs.id
                WHERE cs.class_id = ? AND s.day = ? AND s.lesson_hour_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("isi", $classId, $day, $lessonHourId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO schedules (day, lesson_hour_id, class_subject_id) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $data['day'], $data['lesson_hour_id'], $data['class_subject_id']);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
