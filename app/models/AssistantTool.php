<?php
// FILE: /app/models/AssistantTool.php

require_once __DIR__ . '/../core/Model.php';

class AssistantTool extends Model {

    protected $table = 'assistant_tools';

    public function createTool($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateTool($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByAssistant($assistantId, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE assistant_id = ? AND tenant_id = ? ORDER BY created_at ASC";
        $stmt = $this->query($sql, [$assistantId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function getEnabledByAssistant($assistantId, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE assistant_id = ? AND tenant_id = ? AND is_enabled = 1 ORDER BY created_at ASC";
        $stmt = $this->query($sql, [$assistantId, $tenantId]);
        return $stmt->fetchAll();
    }
}
