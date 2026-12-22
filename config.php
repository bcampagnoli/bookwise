<?php

return [
    'database' => [
        'driver' => 'sqlite',
        'database' => getenv('DB_DATABASE') ?: __DIR__ . '/database/database.sqlite',
    ],
];
