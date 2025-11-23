<?php
// FILE: /app/models/Assistant.php

require_once __DIR__ . '/../core/Model.php';

class Assistant extends Model {

    protected $table = 'assistants';

    public function createAssistant($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateAssistant($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId, $status = 'active') {
        if ($status) {
            $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? AND status = ? ORDER BY created_at DESC";
            $stmt = $this->query($sql, [$tenantId, $status]);
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? ORDER BY created_at DESC";
            $stmt = $this->query($sql, [$tenantId]);
        }

        return $stmt->fetchAll();
    }

    public function getBySlug($slug, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE slug = ? AND tenant_id = ? LIMIT 1";
        $stmt = $this->query($sql, [$slug, $tenantId]);
        return $stmt->fetch();
    }

    public function getWithModel($id, $tenantId) {
        $sql = "SELECT a.*, m.display_name as model_name, m.model_name as model_key
                FROM {$this->table} a
                LEFT JOIN llm_models m ON a.default_model_id = m.id
                WHERE a.id = ? AND a.tenant_id = ?
                LIMIT 1";
        $stmt = $this->query($sql, [$id, $tenantId]);
        return $stmt->fetch();
    }

    public function countByTenant($tenantId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE tenant_id = ? AND status = 'active'";
        $stmt = $this->query($sql, [$tenantId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
}
