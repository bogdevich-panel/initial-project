<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\enums\OrderMode;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var OrderSearchState $searchState */
?>
<div class="dropdown">
    <button class="btn btn-th btn-default dropdown-toggle" type="button" id="modeFilterDropdown"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
        <?= Yii::t('orders', 'Mode') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="modeFilterDropdown">
        <li<?= $searchState->getMode() === null ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode(null))) ?>">
                <?= Yii::t('orders', 'All') ?>
            </a>
        </li>
        <li<?= $searchState->getMode() === OrderMode::MANUAL_SLUG ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode(OrderMode::MANUAL_SLUG))) ?>">
                <?= Yii::t('orders', 'Manual') ?>
            </a>
        </li>
        <li<?= $searchState->getMode() === OrderMode::AUTO_SLUG ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode(OrderMode::AUTO_SLUG))) ?>">
                <?= Yii::t('orders', 'Auto') ?>
            </a>
        </li>
    </ul>
</div>
