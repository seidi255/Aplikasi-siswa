<?php

namespace App\Models;

use App\Core\Model;

class ClassSubjectModel extends Model
{
    public function getByClass($classId)
    {
        // Get subjects assigned to a class, with Subject name and Teacher name
        $stmt = $this->db->prepare("SELECT cs.id, s.name as subject_name, t.name as teacher_name, cs.subject_id, cs.teacher_id
                                    FROM class_subjects cs
                                    JOIN subjects s ON cs.subject_id = s.id
                                    JOIN teachers t ON cs.teacher_id = t.id
                                    WHERE cs.class_id = ?
                                    ORDER BY s.name ASC");
        $stmt->bind_param("i", $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function assign($classId, $subjectId, $teacherId)
    {
        // Check if exists first to avoid SQL error (though unique key exists)
        if ($this->exists($classId, $subjectId)) {
            return false;
        }

        $stmt = $this->db->prepare("INSERT INTO class_subjects (class_id, subject_id, teacher_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $classId, $subjectId, $teacherId);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM class_subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function exists($classId, $subjectId)
    {
        $stmt = $this->db->prepare("SELECT id FROM class_subjects WHERE class_id = ? AND subject_id = ?");
        $stmt->bind_param("ii", $classId, $subjectId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
