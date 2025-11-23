<?php
// FILE: /app/models/KnowledgeChunk.php

require_once __DIR__ . '/../core/Model.php';

class KnowledgeChunk extends Model {

    protected $table = 'knowledge_chunks';

    public function createChunk($data) {
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function getBySource($sourceId, $tenantId) {
        $sql = "SELECT * FROM {$this->table} WHERE source_id = ? AND tenant_id = ? ORDER BY created_at ASC";
        $stmt = $this->query($sql, [$sourceId, $tenantId]);
        return $stmt->fetchAll();
    }

    public function searchByKeyword($tenantId, $keyword, $limit = 5) {
        $sql = "SELECT * FROM {$this->table}
                WHERE tenant_id = ? AND content_text LIKE ?
                ORDER BY LENGTH(content_text) ASC
                LIMIT ?";
        $stmt = $this->query($sql, [$tenantId, "%{$keyword}%", $limit]);
        return $stmt->fetchAll();
    }

    public function searchForAssistant($assistantId, $tenantId, $query, $limit = 3) {
        $keywords = explode(' ', strtolower($query));
        $keywords = array_filter($keywords, function($word) {
            return strlen($word) > 3;
        });

        if (empty($keywords)) {
            return [];
        }

        $keyword = $keywords[0];

        $sql = "SELECT kc.*
                FROM {$this->table} kc
                INNER JOIN assistant_knowledge ak ON kc.source_id = ak.source_id
                WHERE ak.assistant_id = ? AND kc.tenant_id = ? AND kc.content_text LIKE ?
                ORDER BY LENGTH(kc.content_text) ASC
                LIMIT ?";

        $stmt = $this->query($sql, [$assistantId, $tenantId, "%{$keyword}%", $limit]);
        return $stmt->fetchAll();
    }

    public function deleteBySource($sourceId, $tenantId) {
        $sql = "DELETE FROM {$this->table} WHERE source_id = ? AND tenant_id = ?";
        $this->query($sql, [$sourceId, $tenantId]);
    }
}
