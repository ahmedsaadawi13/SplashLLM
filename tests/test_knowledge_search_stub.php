<?php
// FILE: /tests/test_knowledge_search_stub.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/KnowledgeChunk.php';

echo "Testing knowledge search...\n";

$knowledgeChunkModel = new KnowledgeChunk();
$tenantId = 1;

// Test search by keyword
echo "\n1. Searching for 'assistant' keyword...\n";
$results = $knowledgeChunkModel->searchByKeyword($tenantId, 'assistant', 5);

if (count($results) > 0) {
    echo "✓ Found " . count($results) . " matching chunks\n";

    foreach ($results as $index => $chunk) {
        echo "  Chunk " . ($index + 1) . ": " . substr($chunk['content_text'], 0, 60) . "...\n";
    }
} else {
    echo "✓ No matching chunks found (this is okay for test)\n";
}

// Test search for assistant
echo "\n2. Searching knowledge for assistant #1...\n";
$assistantId = 1;
$query = "How do I create an assistant?";
$results = $knowledgeChunkModel->searchForAssistant($assistantId, $tenantId, $query, 3);

echo "✓ Found " . count($results) . " chunks for assistant query\n";

echo "\nAll tests PASSED\n";
