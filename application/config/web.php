<?php
declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

Yii::$container->setSingletons(require __DIR__ . '/di.php');

$config = [
    'id' => 'basic',
    'name' => env('APP_NAME', 'Initial project'),
    'language' => env('APP_LANGUAGE', 'en'),
    'sourceLanguage' => 'en',
    'basePath' => dirname(__DIR__),
    'timeZone' => env('APP_TIMEZONE', 'UTC'),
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
                    'sourceLanguage' => 'en',
                    'forceTranslation' => true,
                    'fileMap' => [
                        'app' => 'app.php',
                    ],
                ],
                'orders*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/translations',
                    'sourceLanguage' => 'en',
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
        ],
        'db' => $db,
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
    ],
    'modules' => [
        'orders' => [
            'class' => 'app\modules\orders\Module',
            'perPage' => $params['ordersPerPage'],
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
