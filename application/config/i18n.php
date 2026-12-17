<?php
declare(strict_types=1);

/**
 * Общая конфигурация i18n для всех entry point-ов (web, console, tests).
 */
return [
    'class' => 'yii\i18n\I18N',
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
            'basePath' => '@app/modules/orders/translations',
            'sourceLanguage' => 'en',
            'forceTranslation' => true,
            'fileMap' => [
                'orders' => 'orders.php',
            ],
        ],
    ],
];
