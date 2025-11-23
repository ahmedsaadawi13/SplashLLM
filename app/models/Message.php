<?php
// FILE: /app/models/Message.php

require_once __DIR__ . '/../core/Model.php';

class Message extends Model {

    protected $table = 'messages';

    public function createMessage($data) {
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function getByConversation($conversationId, $tenantId) {
        $sql = "SELECT * FROM {$this->table}
                WHERE conversation_id = ? AND tenant_id = ?
                ORDER BY created_at ASC";
        $stmt = $this->query($sql, [$conversationId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function getRecentByConversation($conversationId, $tenantId, $limit = 20) {
        $sql = "SELECT * FROM {$this->table}
                WHERE conversation_id = ? AND tenant_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = $this->query($sql, [$conversationId, $tenantId, $limit]);
        $messages = $stmt->fetchAll();
        return array_reverse($messages);
    }
}
