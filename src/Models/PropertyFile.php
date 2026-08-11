<?php

class PropertyFile extends Model {
    public function save($data) {
        $this->db->query("INSERT INTO property_files (property_id, file_name, file_url, file_type) VALUES (?, ?, ?, ?)", [
            $data['property_id'],
            $data['file_name'],
            $data['file_url'],
            $data['file_type']
        ]);
        return true;
    }

    public function getFirstImageByPropertyId($property_id) {
        $stmt = $this->db->query("SELECT file_url FROM property_files WHERE property_id = ? AND file_type = 'Image' ORDER BY created_at ASC LIMIT 1", [$property_id]);
        $result = $stmt->fetch();
        return $result ? $result['file_url'] : null;
    }

    public function getByPropertyId($property_id) {
        $stmt = $this->db->query("SELECT * FROM property_files WHERE property_id = ? ORDER BY created_at ASC", [$property_id]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        // We should also delete the actual file if we can, but let's at least delete from DB
        $this->db->query("DELETE FROM property_files WHERE id = ?", [$id]);
        return true;
    }
}
