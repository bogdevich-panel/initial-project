<?php
declare(strict_types=1);

return [
    'class' => 'yii\db\Connection',
    'dsn' => env('DB_DSN') ?: sprintf(
        'mysql:host=%s;port=%s;dbname=%s',
        env('DB_HOST', ''),
        env('DB_PORT', ''),
        env('DB_NAME', '')
    ),
    'username' => env('DB_USER', ''),
    'password' => env('DB_PASSWORD', ''),
    'charset' => env('DB_CHARSET', ''),
    'enableSchemaCache' => true,
    'schemaCacheDuration' => (int) env('DB_SCHEMA_CACHE_DURATION', 3600),
    'schemaCache' => 'cache',
];
