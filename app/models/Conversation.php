<?php
// FILE: /app/models/Conversation.php

require_once __DIR__ . '/../core/Model.php';

class Conversation extends Model {

    protected $table = 'conversations';

    public function createConversation($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateConversation($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId, $limit = 50, $offset = 0) {
        $sql = "SELECT c.*, a.name as assistant_name
                FROM {$this->table} c
                LEFT JOIN assistants a ON c.assistant_id = a.id
                WHERE c.tenant_id = ?
                ORDER BY c.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$tenantId, $limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getByAssistant($assistantId, $tenantId, $limit = 50) {
        $sql = "SELECT * FROM {$this->table}
                WHERE assistant_id = ? AND tenant_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = $this->query($sql, [$assistantId, $tenantId, $limit]);
        return $stmt->fetchAll();
    }

    public function countByTenant($tenantId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE tenant_id = ?";
        $stmt = $this->query($sql, [$tenantId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    public function closeConversation($id, $tenantId) {
        $sql = "UPDATE {$this->table} SET status = 'closed', closed_at = ?, updated_at = ?
                WHERE id = ? AND tenant_id = ?";
        $this->query($sql, [date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $id, $tenantId]);
    }
}
