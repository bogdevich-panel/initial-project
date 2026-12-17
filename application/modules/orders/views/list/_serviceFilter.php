<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\ServiceCounterCollection;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var ServiceCounterCollection $serviceCountersCollection */
/** @var string $route */
/** @var OrderSearchState $searchState */
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="serviceFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'Service') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="serviceFilterDropdown">
        <li<?= $searchState->getServiceId() === null ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withService(null))) ?>">
                <?= Yii::t('orders', 'All ({count})', ['count' => $serviceCountersCollection->getTotal()]) ?>
            </a>
        </li>
        <?php foreach ($serviceCountersCollection as $serviceCounter): ?>
            <li<?= $searchState->getServiceId() === $serviceCounter->getId() ? ' class="active"' : '' ?>>
                <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withService($serviceCounter->getId()))) ?>">
                    <span class="label-id"><?= $serviceCounter->getCount() ?></span>
                    <?= Html::encode(Yii::t('orders', $serviceCounter->getName())) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
