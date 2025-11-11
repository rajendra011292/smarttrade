<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'SmartTrade',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => $_ENV['APP_DEBUG'] ?? false,
    'url' => $_ENV['APP_URL'] ?? 'http://smarttrade.test',
    'timezone' => 'UTC',
    'locale' => 'en',
    
    'key' => $_ENV['APP_KEY'] ?? '',
    'jwt_secret' => $_ENV['JWT_SECRET'] ?? 'your-secret-key',
    
    'session' => [
        'driver' => $_ENV['SESSION_DRIVER'] ?? 'file',
        'lifetime' => $_ENV['SESSION_LIFETIME'] ?? 120,
        'path' => __DIR__ . '/../storage/sessions',
    ],
    
    'cache' => [
        'default' => 'file',
        'stores' => [
            'file' => [
                'driver' => 'file',
                'path' => __DIR__ . '/../storage/cache',
            ],
        ],
    ],
];
