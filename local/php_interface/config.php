<?php
// Конфиг под разные окружения (dev / prod)
$env = getenv('ENV') ?: 'dev';

$cfg = [
    'dev' => [
        'db' => __DIR__ . '/../data/animals.db',
        'name' => 'Зоопарк Dev',
        'debug' => true,
    ],
    'prod' => [
        'db' => __DIR__ . '/../data/animals.db',
        'name' => 'Зоопарк',
        'debug' => false,
    ],
];

$CONFIG = $cfg[$env] ?? $cfg['dev'];
