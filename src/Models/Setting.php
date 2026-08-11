<?php

class Setting extends Model {
    public function get($key) {
        $stmt = $this->db->query("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : null;
    }

    public function set($key, $value) {
        // SQLite check
        $stmt = $this->db->query("SELECT COUNT(*) FROM settings WHERE setting_key = ?", [$key]);
        if ($stmt->fetchColumn() > 0) {
            $this->db->query("UPDATE settings SET setting_value = ? WHERE setting_key = ?", [$value, $key]);
        } else {
            $this->db->query("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)", [$key, $value]);
        }
        return true;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
        $results = $stmt->fetchAll();
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function increment($key, $amount = 1) {
        $current = intval($this->get($key));
        $this->set($key, $current + $amount);
        return $current + $amount;
    }
}
