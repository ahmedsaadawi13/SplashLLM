<?php
// FILE: /tests/test_db_connection.php

require_once __DIR__ . '/../app/core/Database.php';

echo "Testing database connection...\n";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    if ($conn) {
        echo "✓ Database connection successful!\n";

        $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "✓ Found {$result['count']} users in database\n";

        echo "\nTest PASSED\n";
    } else {
        echo "✗ Database connection failed\n";
        echo "\nTest FAILED\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nTest FAILED\n";
}
