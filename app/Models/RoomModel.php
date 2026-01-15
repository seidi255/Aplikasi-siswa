<?php

namespace App\Models;

use App\Core\Model;

class RoomModel extends Model
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM rooms ORDER BY name ASC");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO rooms (name, capacity, type) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $data['name'], $data['capacity'], $data['type']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE rooms SET name = ?, capacity = ?, type = ? WHERE id = ?");
        $stmt->bind_param("sisi", $data['name'], $data['capacity'], $data['type'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
