<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\enums\OrderMode;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $filter */
/** @var string $route */
/** @var array $currentParams */

$filterWithoutMode = $filter;
unset($filterWithoutMode['mode']);

$manualFilter = $filter;
$manualFilter['mode'] = OrderMode::MANUAL_SLUG;

$autoFilter = $filter;
$autoFilter['mode'] = OrderMode::AUTO_SLUG;

$activeMode = isset($filter['mode']) ? (string)$filter['mode'] : null;
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="modeFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'Mode') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="modeFilterDropdown">
        <li<?= $activeMode === null || $activeMode === '' ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $filterWithoutMode])) ?>">
                <?= Yii::t('orders', 'All') ?>
            </a>
        </li>
        <li<?= $activeMode === OrderMode::MANUAL_SLUG ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $manualFilter])) ?>">
                <?= Yii::t('orders', 'Manual') ?>
            </a>
        </li>
        <li<?= $activeMode === OrderMode::AUTO_SLUG ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $autoFilter])) ?>">
                <?= Yii::t('orders', 'Auto') ?>
            </a>
        </li>
    </ul>
</div>
