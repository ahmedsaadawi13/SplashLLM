<?php
// FILE: /tests/test_tenant_isolation.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Assistant.php';
require_once __DIR__ . '/../app/models/Conversation.php';

echo "Testing tenant isolation...\n";

$assistantModel = new Assistant();
$conversationModel = new Conversation();

// Test 1: Tenant 1 can only see their assistants
echo "\n1. Testing tenant isolation for assistants...\n";
$tenant1Assistants = $assistantModel->getByTenant(1);

$validIsolation = true;
foreach ($tenant1Assistants as $assistant) {
    if ($assistant['tenant_id'] != 1) {
        echo "✗ Found assistant from another tenant!\n";
        $validIsolation = false;
    }
}

if ($validIsolation) {
    echo "✓ Tenant 1 assistants properly isolated (" . count($tenant1Assistants) . " assistants)\n";
} else {
    echo "✗ Tenant isolation failed for assistants\n";
    exit(1);
}

// Test 2: Verify tenant_id filtering in queries
echo "\n2. Testing conversation isolation...\n";
$tenant1Conversations = $conversationModel->getByTenant(1, 100);

$validIsolation = true;
foreach ($tenant1Conversations as $conversation) {
    if ($conversation['tenant_id'] != 1) {
        echo "✗ Found conversation from another tenant!\n";
        $validIsolation = false;
    }
}

if ($validIsolation) {
    echo "✓ Tenant 1 conversations properly isolated (" . count($tenant1Conversations) . " conversations)\n";
} else {
    echo "✗ Tenant isolation failed for conversations\n";
    exit(1);
}

// Test 3: Cross-tenant data access prevention
echo "\n3. Testing cross-tenant access prevention...\n";
$assistantBySlug = $assistantModel->getBySlug('support-bot', 999);

if (!$assistantBySlug) {
    echo "✓ Correctly prevented cross-tenant access (non-existent tenant)\n";
} else {
    echo "✗ Should have prevented cross-tenant access\n";
    exit(1);
}

echo "\nAll tests PASSED\n";
echo "Tenant isolation is working correctly!\n";
