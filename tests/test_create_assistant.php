<?php
// FILE: /tests/test_create_assistant.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Assistant.php';

echo "Testing assistant creation...\n";

$assistantModel = new Assistant();

// Create test assistant
$testData = [
    'tenant_id' => 1,
    'name' => 'Test Assistant',
    'slug' => 'test-assistant-' . time(),
    'description' => 'A test assistant',
    'default_model_id' => 1,
    'temperature' => 0.7,
    'top_p' => 1.0,
    'max_tokens' => 1000,
    'system_prompt' => 'You are a test assistant.',
    'visibility' => 'private',
    'status' => 'active',
    'created_by_user_id' => 2
];

$assistantId = $assistantModel->createAssistant($testData);

if ($assistantId) {
    echo "✓ Assistant created successfully with ID: {$assistantId}\n";

    // Verify it was created
    $assistant = $assistantModel->find($assistantId);

    if ($assistant && $assistant['name'] === 'Test Assistant') {
        echo "✓ Assistant retrieved successfully\n";
        echo "  Name: {$assistant['name']}\n";
        echo "  Slug: {$assistant['slug']}\n";
    } else {
        echo "✗ Failed to retrieve assistant\n";
        exit(1);
    }

    // Test slug retrieval
    $assistantBySlug = $assistantModel->getBySlug($testData['slug'], 1);

    if ($assistantBySlug) {
        echo "✓ Assistant retrieved by slug successfully\n";
    } else {
        echo "✗ Failed to retrieve assistant by slug\n";
        exit(1);
    }

    echo "\nAll tests PASSED\n";
} else {
    echo "✗ Failed to create assistant\n";
    exit(1);
}
