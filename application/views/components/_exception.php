<?php
declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $message */
?>
<div class="alert alert-danger" role="alert">
    <?= Html::encode($message) ?>
</div>
