<?php
// FILE: /app/models/TenantUsage.php

require_once __DIR__ . '/../core/Model.php';

class TenantUsage extends Model {

    protected $table = 'tenant_usage';

    public function getByTenantAndMonth($tenantId, $month) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? AND month = ? LIMIT 1";
        $stmt = $this->query($sql, [$tenantId, $month]);
        return $stmt->fetch();
    }

    public function increment($tenantId, $month, $increments) {
        $setParts = [];
        $values = [];

        foreach ($increments as $column => $value) {
            $setParts[] = "{$column} = {$column} + ?";
            $values[] = $value;
        }

        $setParts[] = "updated_at = ?";
        $values[] = date('Y-m-d H:i:s');

        $values[] = $tenantId;
        $values[] = $month;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts) . " WHERE tenant_id = ? AND month = ?";
        $stmt = $this->query($sql, $values);

        return $stmt->rowCount();
    }

    public function getRecentMonths($tenantId, $limit = 6) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? ORDER BY month DESC LIMIT ?";
        $stmt = $this->query($sql, [$tenantId, $limit]);
        return $stmt->fetchAll();
    }
}
