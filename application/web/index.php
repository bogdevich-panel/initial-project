<?php
declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

defined('YII_DEBUG') or define('YII_DEBUG', (bool) env('APP_DEBUG', false));
defined('YII_ENV') or define('YII_ENV', env('APP_ENV', 'prod'));

require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
