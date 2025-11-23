<?php
// FILE: /app/models/TenantApiKey.php

require_once __DIR__ . '/../core/Model.php';

class TenantApiKey extends Model {

    protected $table = 'tenant_api_keys';

    public function createApiKey($data) {
        if (!isset($data['api_key'])) {
            $data['api_key'] = 'sk_' . bin2hex(random_bytes(32));
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateApiKey($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? ORDER BY created_at DESC";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetchAll();
    }

    public function verifyApiKey($apiKey) {
        $sql = "SELECT * FROM {$this->table} WHERE api_key = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->query($sql, [$apiKey]);
        return $stmt->fetch();
    }

    public function getWithTenant($apiKey) {
        $sql = "SELECT ak.*, t.name as tenant_name, t.slug as tenant_slug, t.status as tenant_status
                FROM {$this->table} ak
                LEFT JOIN tenants t ON ak.tenant_id = t.id
                WHERE ak.api_key = ? AND ak.is_active = 1
                LIMIT 1";
        $stmt = $this->query($sql, [$apiKey]);
        return $stmt->fetch();
    }

    public function revokeApiKey($id, $tenantId) {
        $sql = "UPDATE {$this->table} SET is_active = 0, updated_at = ? WHERE id = ? AND tenant_id = ?";
        $this->query($sql, [date('Y-m-d H:i:s'), $id, $tenantId]);
    }
}
