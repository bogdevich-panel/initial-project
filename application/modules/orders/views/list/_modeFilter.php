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
        <?= Yii::t('orders', 'column.mode') ?>
        <span class="caret"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="modeFilterDropdown">
        <li<?= $searchState->getMode() === null ? ' class="active"' : '' ?>>
            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode(null))) ?>">
                <?= Yii::t('orders', 'filter.all') ?>
            </a>
        </li>
        <?php foreach (OrderMode::all() as $mode): ?>
            <li<?= $searchState->getMode() === $mode->getSlug() ? ' class="active"' : '' ?>>
                <a href="<?= Html::encode(UrlHelper::buildUrl($route, $searchState->withMode($mode->getSlug()))) ?>">
                    <?= Yii::t('orders', $mode->getLabelKey()) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
