<?php
// FILE: /app/models/PromptTemplateVersion.php

require_once __DIR__ . '/../core/Model.php';

class PromptTemplateVersion extends Model {

    protected $table = 'prompt_template_versions';

    public function createVersion($data) {
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function getByTemplate($promptTemplateId, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE prompt_template_id = ? AND tenant_id = ? ORDER BY version_number DESC";
        $stmt = $this->query($sql, [$promptTemplateId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function getLatestVersion($promptTemplateId, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE prompt_template_id = ? AND tenant_id = ? ORDER BY version_number DESC LIMIT 1";
        $stmt = $this->query($sql, [$promptTemplateId, $tenantId]);
        return $stmt->fetch();
    }

    public function getNextVersionNumber($promptTemplateId, $tenantId) {
        $latest = $this->getLatestVersion($promptTemplateId, $tenantId);
        return $latest ? $latest['version_number'] + 1 : 1;
    }
}
