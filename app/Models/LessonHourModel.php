<?php

namespace App\Models;

use App\Core\Model;

class LessonHourModel extends Model
{
    public function getAll()
    {
        $sql = "SELECT * FROM lesson_hours ORDER BY start_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM lesson_hours WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO lesson_hours (name, start_time, end_time) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['name'], $data['start_time'], $data['end_time']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE lesson_hours SET name = ?, start_time = ?, end_time = ? WHERE id = ?");
        $stmt->bind_param("sssi", $data['name'], $data['start_time'], $data['end_time'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM lesson_hours WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
