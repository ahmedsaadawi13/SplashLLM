<?php
// FILE: /app/models/LlmModel.php

require_once __DIR__ . '/../core/Model.php';

class LlmModel extends Model {

    protected $table = 'llm_models';

    public function createModel($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateModel($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByProvider($providerId, $tenantId = null) {
        if ($tenantId === null) {
            $sql = "SELECT * FROM {$this->table} WHERE provider_id = ? AND is_active = 1";
            $stmt = $this->query($sql, [$providerId]);
        } else {
            $sql = "SELECT * FROM {$this->table}
                    WHERE provider_id = ? AND (tenant_id = ? OR tenant_id IS NULL) AND is_active = 1
                    ORDER BY tenant_id DESC";
            $stmt = $this->query($sql, [$providerId, $tenantId]);
        }

        return $stmt->fetchAll();
    }

    public function getAllAvailable($tenantId) {
        $sql = "SELECT m.*, p.label as provider_label
                FROM {$this->table} m
                LEFT JOIN llm_providers p ON m.provider_id = p.id
                WHERE (m.tenant_id = ? OR m.tenant_id IS NULL) AND m.is_active = 1 AND p.is_active = 1
                ORDER BY m.tenant_id DESC, p.label, m.display_name";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetchAll();
    }
}
