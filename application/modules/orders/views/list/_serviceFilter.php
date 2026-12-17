<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\ServiceCounterCollection;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var ServiceCounterCollection $serviceCountersCollection */
/** @var string $route */
/** @var OrderSearchState $searchState */

$totalCount = $serviceCountersCollection->getTotal();
$allIsActive = $searchState->getServiceId() === null;
$allIsDisabled = $totalCount === 0;
$allClasses = array_filter([
    $allIsActive ? 'active' : null,
    $allIsDisabled ? 'disabled' : null,
]);
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="serviceFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'column.service') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="serviceFilterDropdown">
        <li<?= $allClasses !== [] ? ' class="' . Html::encode(implode(' ', $allClasses)) . '"' : '' ?>>
            <?php if ($allIsDisabled): ?>
                <a tabindex="-1" aria-disabled="true">
            <?php else: ?>
                <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withService(null))) ?>">
            <?php endif; ?>
                <?= Yii::t('orders', 'filter.all_count', ['count' => $totalCount]) ?>
            </a>
        </li>
        <?php foreach ($serviceCountersCollection as $serviceCounter): ?>
            <?php
            $count = $serviceCounter->getCount();
            $isActive = $searchState->getServiceId() === $serviceCounter->getId();
            $isDisabled = $count === 0;
            $classes = array_filter([
                $isActive ? 'active' : null,
                $isDisabled ? 'disabled' : null,
            ]);
            ?>
            <li<?= $classes !== [] ? ' class="' . Html::encode(implode(' ', $classes)) . '"' : '' ?>>
                <?php if ($isDisabled): ?>
                    <a tabindex="-1" aria-disabled="true">
                <?php else: ?>
                    <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withService($serviceCounter->getId()))) ?>">
                <?php endif; ?>
                    <span class="label-id"><?= $count ?></span>
                    <?= Html::encode($serviceCounter->getName()) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
