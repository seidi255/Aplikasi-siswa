<?php

namespace App\Models;

use App\Core\Model;

class PointRuleModel extends Model
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM point_rules ORDER BY type ASC, name ASC");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM point_rules WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO point_rules (name, type, points) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $data['name'], $data['type'], $data['points']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE point_rules SET name = ?, type = ?, points = ? WHERE id = ?");
        $stmt->bind_param("ssii", $data['name'], $data['type'], $data['points'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM point_rules WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
