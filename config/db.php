<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => getenv('DB_DSN') ?: sprintf(
        'mysql:host=%s;dbname=%s',
        getenv('DB_HOST') ?: 'db',
        getenv('DB_NAME') ?: 'yii2basic'
    ),
    'username' => getenv('DB_USER') ?: 'yii2',
    'password' => getenv('DB_PASSWORD') ?: 'yii2',
    'charset' => 'utf8mb4',
];
