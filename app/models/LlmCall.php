<?php
// FILE: /app/models/LlmCall.php

require_once __DIR__ . '/../core/Model.php';

class LlmCall extends Model {

    protected $table = 'llm_calls';

    public function getByConversation($conversationId, $tenantId) {
        $sql = "SELECT * FROM {$this->table}
                WHERE conversation_id = ? AND tenant_id = ?
                ORDER BY created_at DESC";
        $stmt = $this->query($sql, [$conversationId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function getByTenant($tenantId, $limit = 100, $offset = 0) {
        $sql = "SELECT lc.*, a.name as assistant_name, m.display_name as model_name
                FROM {$this->table} lc
                LEFT JOIN assistants a ON lc.assistant_id = a.id
                LEFT JOIN llm_models m ON lc.model_id = m.id
                WHERE lc.tenant_id = ?
                ORDER BY lc.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$tenantId, $limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getTotalTokensByTenant($tenantId, $startDate = null, $endDate = null) {
        if ($startDate && $endDate) {
            $sql = "SELECT SUM(estimated_input_tokens) as input_tokens,
                           SUM(estimated_output_tokens) as output_tokens
                    FROM {$this->table}
                    WHERE tenant_id = ? AND created_at >= ? AND created_at <= ?";
            $stmt = $this->query($sql, [$tenantId, $startDate, $endDate]);
        } else {
            $sql = "SELECT SUM(estimated_input_tokens) as input_tokens,
                           SUM(estimated_output_tokens) as output_tokens
                    FROM {$this->table}
                    WHERE tenant_id = ?";
            $stmt = $this->query($sql, [$tenantId]);
        }

        return $stmt->fetch();
    }
}
