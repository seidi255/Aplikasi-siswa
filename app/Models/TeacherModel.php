<?php

namespace App\Models;

use App\Core\Model;

class TeacherModel extends Model
{
    public function getAll($search = '', $limit = 10, $offset = 0)
    {
        $search = "%$search%";
        $stmt = $this->db->prepare("SELECT * FROM teachers WHERE name LIKE ? OR nip LIKE ? ORDER BY name ASC LIMIT ? OFFSET ?");
        $stmt->bind_param("ssii", $search, $search, $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll($search = '')
    {
        $search = "%$search%";
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM teachers WHERE name LIKE ? OR nip LIKE ?");
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM teachers WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO teachers (nip, name, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['nip'], $data['name'], $data['phone']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE teachers SET nip = ?, name = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $data['nip'], $data['name'], $data['phone'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM teachers WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
