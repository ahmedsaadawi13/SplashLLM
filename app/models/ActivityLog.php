<?php
// FILE: /app/models/ActivityLog.php

require_once __DIR__ . '/../core/Model.php';

class ActivityLog extends Model {

    protected $table = 'activity_logs';

    public function log($tenantId, $userId, $action, $entityType, $entityId, $details = null) {
        $data = [
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details_json' => $details ? json_encode($details) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        return $this->create($data);
    }

    public function getByTenant($tenantId, $limit = 100, $offset = 0) {
        $sql = "SELECT al.*, u.name as user_name, u.email as user_email
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE al.tenant_id = ?
                ORDER BY al.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$tenantId, $limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getByUser($userId, $tenantId, $limit = 50) {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ? AND tenant_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = $this->query($sql, [$userId, $tenantId, $limit]);
        return $stmt->fetchAll();
    }

    public function getByEntity($entityType, $entityId, $tenantId) {
        $sql = "SELECT al.*, u.name as user_name
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE al.entity_type = ? AND al.entity_id = ? AND al.tenant_id = ?
                ORDER BY al.created_at DESC";
        $stmt = $this->query($sql, [$entityType, $entityId, $tenantId]);
        return $stmt->fetchAll();
    }
}
