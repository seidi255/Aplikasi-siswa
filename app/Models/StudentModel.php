<?php

namespace App\Models;

use App\Core\Model;

class StudentModel extends Model
{
    public function getAll($limit = 10, $offset = 0, $search = '', $class_id = '')
    {
        $sql = "SELECT students.*, classes.name as class_name 
                FROM students 
                LEFT JOIN classes ON students.class_id = classes.id 
                WHERE (students.name LIKE ? OR students.nis LIKE ?)";

        $types = "ss";
        $params = ["%$search%", "%$search%"];

        if (!empty($class_id)) {
            $sql .= " AND students.class_id = ?";
            $types .= "i";
            $params[] = $class_id;
        }

        $sql .= " ORDER BY students.name ASC LIMIT ? OFFSET ?";
        $types .= "ii";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll($search = '', $class_id = '')
    {
        $sql = "SELECT COUNT(*) as total FROM students WHERE (name LIKE ? OR nis LIKE ?)";
        $types = "ss";
        $params = ["%$search%", "%$search%"];

        if (!empty($class_id)) {
            $sql .= " AND class_id = ?";
            $types .= "i";
            $params[] = $class_id;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getByClass($classId)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE class_id = ? ORDER BY name ASC");
        $stmt->bind_param("i", $classId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($data)
    {
        $stmt = $this->db->prepare("INSERT INTO students (nis, name, class_id, address, gender, photo) VALUES (?, ?, ?, ?, ?, ?)");
        $photo = isset($data['photo']) ? $data['photo'] : null;
        $stmt->bind_param("ssisss", $data['nis'], $data['name'], $data['class_id'], $data['address'], $data['gender'], $photo);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $query = "UPDATE students SET nis = ?, name = ?, class_id = ?, address = ?, gender = ?";
        $types = "ssiss";
        $params = [$data['nis'], $data['name'], $data['class_id'], $data['address'], $data['gender']];

        if (isset($data['photo']) && !empty($data['photo'])) {
            $query .= ", photo = ?";
            $types .= "s";
            $params[] = $data['photo'];
        }

        $query .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;

        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
