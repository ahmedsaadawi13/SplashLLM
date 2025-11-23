<?php
// FILE: /app/models/TenantSubscription.php

require_once __DIR__ . '/../core/Model.php';

class TenantSubscription extends Model {

    protected $table = 'tenant_subscriptions';

    public function createSubscription($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateSubscription($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getActiveByTenant($tenantId) {
        $sql = "SELECT * FROM {$this->table}
                WHERE tenant_id = ? AND status = 'active'
                ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetch();
    }

    public function getWithPlan($tenantId) {
        $sql = "SELECT ts.*, p.name as plan_name, p.max_assistants, p.max_users,
                       p.max_requests_per_month, p.max_estimated_tokens_per_month, p.features_json
                FROM {$this->table} ts
                LEFT JOIN plans p ON ts.plan_id = p.id
                WHERE ts.tenant_id = ? AND ts.status = 'active'
                ORDER BY ts.created_at DESC LIMIT 1";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetch();
    }
}
