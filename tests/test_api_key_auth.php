<?php
// FILE: /tests/test_api_key_auth.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/TenantApiKey.php';

echo "Testing API key authentication...\n";

$apiKeyModel = new TenantApiKey();

// Test 1: Valid API key
echo "\n1. Testing valid API key...\n";
$validKey = 'sk_demo_1234567890abcdef1234567890abcdef';
$keyData = $apiKeyModel->getWithTenant($validKey);

if ($keyData && $keyData['is_active']) {
    echo "✓ Valid API key authenticated successfully\n";
    echo "  Tenant: {$keyData['tenant_name']}\n";
    echo "  Label: {$keyData['label']}\n";
} else {
    echo "✗ Failed to authenticate valid API key\n";
    exit(1);
}

// Test 2: Invalid API key
echo "\n2. Testing invalid API key...\n";
$invalidKey = 'sk_invalid_key';
$keyData = $apiKeyModel->getWithTenant($invalidKey);

if (!$keyData) {
    echo "✓ Correctly rejected invalid API key\n";
} else {
    echo "✗ Should have rejected invalid API key\n";
    exit(1);
}

// Test 3: Create new API key
echo "\n3. Creating new API key...\n";
$newKeyId = $apiKeyModel->createApiKey([
    'tenant_id' => 1,
    'label' => 'Test API Key',
    'is_active' => 1,
    'rate_limit_per_minute' => 100
]);

if ($newKeyId) {
    $newKey = $apiKeyModel->find($newKeyId);
    echo "✓ New API key created successfully\n";
    echo "  Key: {$newKey['api_key']}\n";
} else {
    echo "✗ Failed to create new API key\n";
    exit(1);
}

echo "\nAll tests PASSED\n";
