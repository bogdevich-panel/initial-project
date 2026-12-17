<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var OrderSearchState $searchState */
?>
<div class="text-right">
    <?= Html::a(
        Yii::t('app', 'export.save_result'),
        UrlHelper::buildUrl($route, $searchState)
    ) ?>
</div>
