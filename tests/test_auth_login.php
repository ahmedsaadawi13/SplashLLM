<?php
// FILE: /tests/test_auth_login.php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/User.php';

echo "Testing authentication...\n";

$userModel = new User();

// Test 1: Valid credentials
echo "\n1. Testing valid credentials...\n";
$user = $userModel->authenticate('admin@democompany.com', 'demo123');

if ($user) {
    echo "✓ Authentication successful for: {$user['email']}\n";
    echo "  Role: {$user['role']}\n";
} else {
    echo "✗ Authentication failed for valid credentials\n";
    exit(1);
}

// Test 2: Invalid password
echo "\n2. Testing invalid password...\n";
$user = $userModel->authenticate('admin@democompany.com', 'wrongpassword');

if (!$user) {
    echo "✓ Correctly rejected invalid password\n";
} else {
    echo "✗ Should have rejected invalid password\n";
    exit(1);
}

// Test 3: Non-existent user
echo "\n3. Testing non-existent user...\n";
$user = $userModel->authenticate('nonexistent@example.com', 'password');

if (!$user) {
    echo "✓ Correctly rejected non-existent user\n";
} else {
    echo "✗ Should have rejected non-existent user\n";
    exit(1);
}

echo "\nAll tests PASSED\n";
