<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\collections\ServiceCounterCollection;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var ServiceCounterCollection $serviceCounters */
/** @var int $totalOrdersByServiceCount */
/** @var array $filter */
/** @var string $route */
/** @var array $currentParams */

$filterWithoutService = $filter;
unset($filterWithoutService['service']);
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="serviceFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'Service') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="serviceFilterDropdown">
        <li>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $filterWithoutService])) ?>">
                <?= Yii::t('orders', 'All ({count})', ['count' => $totalOrdersByServiceCount]) ?>
            </a>
        </li>
        <?php foreach ($serviceCounters as $serviceCounter): ?>
            <?php $serviceFilter = $filter; $serviceFilter['service'] = $serviceCounter->getId(); ?>
            <li>
                <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $serviceFilter])) ?>">
                    <span class="label-id"><?= $serviceCounter->getCount() ?></span>
                    <?= Html::encode(Yii::t('orders', $serviceCounter->getName())) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
