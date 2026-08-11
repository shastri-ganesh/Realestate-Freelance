<?php

class Property extends Model {
    public function getFeaturedActive() {
        $stmt = $this->db->query("SELECT * FROM properties WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6");
        return $stmt->fetchAll();
    }

    public function getFeatured() {
        $stmt = $this->db->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 6");
        return $stmt->fetchAll();
    }

    public function getAllActive($filters = []) {
        $sql = "SELECT * FROM properties WHERE is_active = 1";
        $params = [];

        if (!empty($filters['city'])) {
            $sql .= " AND city LIKE ?";
            $params[] = '%' . $filters['city'] . '%';
        }
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function getAll($filters = []) {
        $sql = "SELECT * FROM properties WHERE 1=1";
        $params = [];

        if (!empty($filters['city'])) {
            $sql .= " AND city LIKE ?";
            $params[] = '%' . $filters['city'] . '%';
        }
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM properties WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function save($data) {
        $stmt = $this->db->query("INSERT INTO properties (title, description, price, type, status, city, state, area_sqft, bedrooms, bathrooms, image_url, document_url, map_url, tag, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $data['title'],
            $data['description'],
            $data['price'],
            $data['type'],
            $data['status'],
            $data['city'],
            $data['state'],
            $data['area_sqft'],
            $data['bedrooms'],
            $data['bathrooms'],
            $data['image_url'],
            $data['document_url'],
            $data['map_url'],
            $data['tag'],
            $data['is_active']
        ]);
        return $this->db->getConnection()->lastInsertId();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE properties SET title = ?, description = ?, price = ?, type = ?, status = ?, city = ?, state = ?, area_sqft = ?, bedrooms = ?, bathrooms = ?, image_url = ?, map_url = ?, tag = ?, is_active = ? WHERE id = ?", [
            $data['title'],
            $data['description'],
            $data['price'],
            $data['type'],
            $data['status'],
            $data['city'],
            $data['state'],
            $data['area_sqft'],
            $data['bedrooms'],
            $data['bathrooms'],
            $data['image_url'],
            $data['map_url'],
            $data['tag'],
            $data['is_active'],
            $id
        ]);
        return true;
    }

    public function delete($id) {
        $this->db->query("DELETE FROM properties WHERE id = ?", [$id]);
        return true;
    }

    public function updateTag($id, $tag) {
        $this->db->query("UPDATE properties SET tag = ? WHERE id = ?", [$tag, $id]);
        return true;
    }

    public function toggleActive($id, $is_active) {
        $this->db->query("UPDATE properties SET is_active = ? WHERE id = ?", [$is_active, $id]);
        return true;
    }
}
