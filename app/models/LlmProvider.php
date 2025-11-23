<?php
// FILE: /app/models/LlmProvider.php

require_once __DIR__ . '/../core/Model.php';

class LlmProvider extends Model {

    protected $table = 'llm_providers';

    public function createProvider($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateProvider($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId) {
        $sql = "SELECT * FROM {$this->table}
                WHERE (tenant_id = ? OR tenant_id IS NULL) AND is_active = 1
                ORDER BY tenant_id DESC, label ASC";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetchAll();
    }

    public function getGlobalProviders() {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id IS NULL AND is_active = 1";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
}
