<?php
// FILE: /app/models/KnowledgeSource.php

require_once __DIR__ . '/../core/Model.php';

class KnowledgeSource extends Model {

    protected $table = 'knowledge_sources';

    public function createSource($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateSource($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? ORDER BY created_at DESC";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetchAll();
    }

    public function getByAssistant($assistantId, $tenantId) {
        $sql = "SELECT ks.*
                FROM {$this->table} ks
                INNER JOIN assistant_knowledge ak ON ks.id = ak.source_id
                WHERE ak.assistant_id = ? AND ks.tenant_id = ?
                ORDER BY ks.created_at DESC";
        $stmt = $this->query($sql, [$assistantId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function attachToAssistant($sourceId, $assistantId, $tenantId) {
        $sql = "INSERT INTO assistant_knowledge (assistant_id, source_id, tenant_id, created_at)
                VALUES (?, ?, ?, ?)";
        $this->query($sql, [$assistantId, $sourceId, $tenantId, date('Y-m-d H:i:s')]);
    }

    public function detachFromAssistant($sourceId, $assistantId) {
        $sql = "DELETE FROM assistant_knowledge WHERE assistant_id = ? AND source_id = ?";
        $this->query($sql, [$assistantId, $sourceId]);
    }
}
