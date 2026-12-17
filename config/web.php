<?php
declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$ordersRoutes = require __DIR__ . '/../modules/orders/config/routes.php';

Yii::$container->setSingletons(require __DIR__ . '/di.php');

$config = [
    'id' => 'basic',
    'name' => env('APP_NAME', 'Yii 2 Basic Project'),
    'language' => env('APP_LANGUAGE', 'ru-RU'),
    'sourceLanguage' => 'en-US',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'orders'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => env('COOKIE_VALIDATION_KEY', ''),
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/translations',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                    ],
                ],
                'orders*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/translations',
                    'sourceLanguage' => 'en-US',
                    'forceTranslation' => true,
                    'fileMap' => [
                        'orders' => 'orders.php',
                    ],
                ],
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => $ordersRoutes,
        ],
        'db' => $db,
    ],
    'modules' => [
        'orders' => [
            'class' => 'app\modules\orders\Module',
            'perPage' => 100,
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // allow access from the Docker bridge gateway (requests arrive via nginx).
        'allowedIPs' => explode(',', env('DEBUG_ALLOWED_IPS', '*')),
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // allow access from the Docker bridge gateway (requests arrive via nginx).
        'allowedIPs' => explode(',', env('GII_ALLOWED_IPS', '*')),
    ];
}

return $config;
