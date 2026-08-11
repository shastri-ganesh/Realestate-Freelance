<?php

class ContactMessage extends Model {
    public function save($data) {
        $this->db->query("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)", [
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['message']
        ]);
        return true;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
