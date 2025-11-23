<?php
// FILE: /tests/test_chat_proxy_stub.php

require_once __DIR__ . '/../app/helpers/ApiClientHelper.php';
require_once __DIR__ . '/../app/helpers/LlmRouterHelper.php';

echo "Testing chat proxy (simulated)...\n";

// Test simulated LLM response
$messages = [
    ['role' => 'user', 'content' => 'Hello, how are you?']
];

$result = ApiClientHelper::simulateLlmResponse($messages, 'TestBot');

if ($result['success']) {
    echo "✓ Simulated LLM response successful\n";
    echo "  Response: " . substr($result['content'], 0, 50) . "...\n";
    echo "  Input tokens: {$result['usage']['prompt_tokens']}\n";
    echo "  Output tokens: {$result['usage']['completion_tokens']}\n";

    echo "\nTest PASSED\n";
} else {
    echo "✗ Simulated LLM response failed\n";
    exit(1);
}
