<?php
// FILE: /config/config.php

return [
    'app' => [
        'name' => 'SplashLLM',
        'env' => getenv('APP_ENV') ?: 'production',
        'debug' => getenv('APP_DEBUG') === 'true',
        'url' => getenv('APP_URL') ?: 'http://localhost',
        'https_only' => getenv('HTTPS_ONLY') === 'true',
    ],

    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => getenv('DB_PORT') ?: '3306',
        'dbname' => getenv('DB_NAME') ?: 'splashllm',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],

    'session' => [
        'lifetime' => 7200,
        'path' => '/',
        'domain' => '',
        'secure' => getenv('HTTPS_ONLY') === 'true',
        'httponly' => true,
    ],

    'storage' => [
        'uploads_path' => __DIR__ . '/../storage/uploads',
        'logs_path' => __DIR__ . '/../storage/logs',
    ],

    'llm' => [
        'simulate' => getenv('SIMULATE_LLM') === 'true',
        'default_timeout' => 30,
    ],
];
