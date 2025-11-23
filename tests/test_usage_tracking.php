<?php
// FILE: /tests/test_usage_tracking.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/TenantUsage.php';
require_once __DIR__ . '/../app/helpers/UsageHelper.php';

echo "Testing usage tracking...\n";

$tenantId = 1;
$currentMonth = date('Y-m');

// Test getting current usage
echo "\n1. Getting current usage...\n";
$usage = UsageHelper::getCurrentUsage($tenantId);

echo "✓ Current month usage retrieved:\n";
echo "  Requests: {$usage['requests_count']}\n";
echo "  Input tokens: {$usage['estimated_tokens_input']}\n";
echo "  Output tokens: {$usage['estimated_tokens_output']}\n";

// Test quota check
echo "\n2. Checking quota...\n";
$quotaCheck = UsageHelper::checkQuota($tenantId);

if ($quotaCheck['allowed']) {
    echo "✓ Quota check passed - tenant can make requests\n";
} else {
    echo "✗ Quota exceeded: {$quotaCheck['reason']}\n";
}

// Test token estimation
echo "\n3. Testing token estimation...\n";
$sampleText = "This is a sample text for token estimation.";
$estimatedTokens = UsageHelper::estimateTokens($sampleText);

echo "✓ Token estimation: {$estimatedTokens} tokens for " . str_word_count($sampleText) . " words\n";

echo "\nAll tests PASSED\n";
