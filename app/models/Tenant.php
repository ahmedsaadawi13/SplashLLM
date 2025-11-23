<?php
// FILE: /app/models/Tenant.php

require_once __DIR__ . '/../core/Model.php';

class Tenant extends Model {

    protected $table = 'tenants';

    public function createTenant($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateTenant($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getBySlug($slug) {
        return $this->first('slug', $slug);
    }

    public function getAllActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
