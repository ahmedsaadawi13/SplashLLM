<?php
// FILE: /app/models/Plan.php

require_once __DIR__ . '/../core/Model.php';

class Plan extends Model {

    protected $table = 'plans';

    public function getAllActive() {
        $sql = "SELECT * FROM {$this->table} ORDER BY price_monthly ASC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    public function getFeaturesArray($plan) {
        if (!empty($plan['features_json'])) {
            return json_decode($plan['features_json'], true);
        }
        return [];
    }
}
