<?php

namespace App\Models;

use App\Core\Model;

class SubjectModel extends Model
{
    public function getAll($limit = 10, $offset = 0, $search = '')
    {
        $sql = "SELECT * FROM subjects WHERE name LIKE ? OR description LIKE ? ORDER BY name ASC LIMIT ? OFFSET ?";
        $searchParam = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssii", $searchParam, $searchParam, $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll($search = '')
    {
        $sql = "SELECT COUNT(*) as total FROM subjects WHERE name LIKE ? OR description LIKE ?";
        $searchParam = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $searchParam, $searchParam);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO subjects (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['name'], $data['description']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE subjects SET name = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['name'], $data['description'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
