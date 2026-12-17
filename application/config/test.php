<?php
declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/test_db.php';

Yii::$container->setSingletons(require __DIR__ . '/di.php');

/**
 * Application configuration shared by all test types
 */
return [
    'id' => 'basic-tests',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['orders'],
    'modules' => [
        'orders' => [
            'class' => 'app\modules\orders\Module',
            'perPage' => $params['ordersPerPage'],
        ],
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'language' => 'en-US',
    'components' => [
        'db' => $db,
        'assetManager' => [
            'basePath' => __DIR__ . '/../web/assets',
        ],
        'urlManager' => [
            'showScriptName' => true,
        ],
        'request' => [
            'cookieValidationKey' => 'test',
            'enableCsrfValidation' => false,
        ],
    ],
    'params' => $params,
];
