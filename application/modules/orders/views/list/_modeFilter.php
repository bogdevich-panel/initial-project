<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\ModeCounterCollection;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\enums\OrderMode;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var ModeCounterCollection $modeCountersCollection */
/** @var string $route */
/** @var OrderSearchState $searchState */

$totalCount = $modeCountersCollection->getTotal();
$allIsActive = $searchState->getMode() === null;
$allIsDisabled = $totalCount === 0;
$allClasses = array_filter([
    $allIsActive ? 'active' : null,
    $allIsDisabled ? 'disabled' : null,
]);
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="modeFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'column.mode') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="modeFilterDropdown">
        <li<?= $allClasses !== [] ? ' class="' . Html::encode(implode(' ', $allClasses)) . '"' : '' ?>>
            <?php if ($allIsDisabled): ?>
                <a tabindex="-1" aria-disabled="true">
            <?php else: ?>
                <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode(null))) ?>">
            <?php endif; ?>
                <?= Yii::t('orders', 'filter.all_count', ['count' => $totalCount]) ?>
            </a>
        </li>
        <?php foreach (OrderMode::all() as $mode): ?>
            <?php
            $count = $modeCountersCollection->getCount((int)$mode->getId());
            $isActive = $searchState->getMode() === $mode->getSlug();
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
                    <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode($mode->getSlug()))) ?>">
                <?php endif; ?>
                    <span class="label-id"><?= $count ?></span>
                    <?= Yii::t('orders', $mode->getLabelKey()) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
