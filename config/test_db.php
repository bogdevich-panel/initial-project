<?php
declare(strict_types=1);

$db = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$db['dsn'] = env('TEST_DB_DSN') ?: sprintf(
    'mysql:host=%s;port=%s;dbname=%s',
    env('TEST_DB_HOST', env('DB_HOST', 'db')),
    env('TEST_DB_PORT', env('DB_PORT', '3306')),
    env('TEST_DB_NAME', env('DB_NAME', 'yii2basic') . '_test')
);

return $db;
