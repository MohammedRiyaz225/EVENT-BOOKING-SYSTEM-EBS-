<?php

// Vercel Serverless Environment Workarounds
$vercelEnv = [
    'APP_KEY' => 'base64:93oerrjgYdJOtB9a2qN2uD7xvoy0h2R4iejJ91VdXv0=',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'true', // Set to true to view errors instead of 500 pages
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'VIEW_COMPILED_PATH' => '/tmp',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => '/tmp/database.sqlite',
];

foreach ($vercelEnv as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Ensure the SQLite database exists in Vercel's writable /tmp directory
if (!file_exists('/tmp/database.sqlite')) {
    // Copy the pre-seeded local database to the writable tmp folder
    $sourceDb = __DIR__ . '/../database/database.sqlite';
    if (file_exists($sourceDb)) {
        copy($sourceDb, '/tmp/database.sqlite');
    } else {
        touch('/tmp/database.sqlite');
    }
}

// Forward Vercel requests to normal Laravel public/index.php
require __DIR__ . '/../public/index.php';
