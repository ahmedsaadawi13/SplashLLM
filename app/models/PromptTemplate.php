<?php
// FILE: /app/models/PromptTemplate.php

require_once __DIR__ . '/../core/Model.php';

class PromptTemplate extends Model {

    protected $table = 'prompt_templates';

    public function createTemplate($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateTemplate($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByTenant($tenantId, $category = null) {
        if ($category) {
            $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? AND category = ? ORDER BY created_at DESC";
            $stmt = $this->query($sql, [$tenantId, $category]);
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE tenant_id = ? ORDER BY created_at DESC";
            $stmt = $this->query($sql, [$tenantId]);
        }

        return $stmt->fetchAll();
    }

    public function getWithVersionCount($tenantId) {
        $sql = "SELECT pt.*, COUNT(ptv.id) as version_count
                FROM {$this->table} pt
                LEFT JOIN prompt_template_versions ptv ON pt.id = ptv.prompt_template_id
                WHERE pt.tenant_id = ?
                GROUP BY pt.id
                ORDER BY pt.created_at DESC";
        $stmt = $this->query($sql, [$tenantId]);
        return $stmt->fetchAll();
    }
}
