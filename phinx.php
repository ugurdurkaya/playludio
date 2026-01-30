<?php

// .env dosyasını yükle
function loadEnv($path) {
    if (!file_exists($path)) {
        return [];
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        list($key, $value) = explode('=', $line, 2);
        $env[trim($key)] = trim($value);
    }
    
    return $env;
}

$dotenv = loadEnv(__DIR__ . '/.env');

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds'
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',
            'host' => $dotenv['DB_HOST'] ?? 'localhost',
            'name' => $dotenv['DB_NAME'] ?? 'wordle',
            'user' => $dotenv['DB_USER'] ?? 'root',
            'pass' => $dotenv['DB_PASS'] ?? '',
            'port' => '3306',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ],
        'production' => [
            'adapter' => 'mysql',
            'host' => $dotenv['DB_HOST'] ?? 'localhost',
            'name' => $dotenv['DB_NAME'] ?? 'wordle',
            'user' => $dotenv['DB_USER'] ?? 'root',
            'pass' => $dotenv['DB_PASS'] ?? '',
            'port' => '3306',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]
    ],
    'version_order' => 'creation'
];
