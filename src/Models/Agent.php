<?php
class Agent extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM agents ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM agents WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function save($data) {
        $stmt = $this->db->query("INSERT INTO agents (name, role, phone, email, image_url) VALUES (?, ?, ?, ?, ?)", [
            $data['name'],
            $data['role'],
            $data['phone'],
            $data['email'],
            $data['image_url'] ?? ''
        ]);
        return $this->db->lastInsertId();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM agents WHERE id = ?", [$id]);
    }
}
