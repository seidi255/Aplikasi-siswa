<?php

namespace App\Models;

use App\Core\Model;

class ClassModel extends Model
{
    public function getAll($limit = 10, $offset = 0, $search = '')
    {
        $sql = "SELECT * FROM classes WHERE name LIKE ? ORDER BY name ASC LIMIT ? OFFSET ?";
        $searchParam = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sii", $searchParam, $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll($search = '')
    {
        $sql = "SELECT COUNT(*) as total FROM classes WHERE name LIKE ?";
        $searchParam = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $searchParam);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM classes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO classes (name, level, major, capacity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $data['name'], $data['level'], $data['major'], $data['capacity']);
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE classes SET name = ?, level = ?, major = ?, capacity = ? WHERE id = ?");
        $stmt->bind_param("sssii", $data['name'], $data['level'], $data['major'], $data['capacity'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function getStats()
    {
        $sql = "SELECT c.name, 
                       COUNT(s.id) as total,
                       SUM(CASE WHEN s.gender = 'L' THEN 1 ELSE 0 END) as male,
                       SUM(CASE WHEN s.gender = 'P' THEN 1 ELSE 0 END) as female
                FROM classes c
                LEFT JOIN students s ON c.id = s.class_id
                GROUP BY c.id
                ORDER BY c.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
