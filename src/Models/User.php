<?php
class User extends Model {
    public function login($email, $password) {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM users WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function updatePassword($id, $hashedPassword) {
        $this->db->query("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $id]);
        return true;
    }
}
