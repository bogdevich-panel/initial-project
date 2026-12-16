<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\bootstrap4\BootstrapAsset;
use yii\helpers\Html;

BootstrapAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> — Orders</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div class="container py-4">
    <?= $content ?>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
