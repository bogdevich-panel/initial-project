<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\enums\OrderStatus;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var array $currentParams */
/** @var string|null $activeStatus */
/** @var string $searchFormAction */
/** @var string $searchValue */
/** @var string $searchField */
/** @var array $filter */

$statusTabs = [
    [Yii::t('orders', 'All orders'), null],
    [Yii::t('orders', 'Pending'), OrderStatus::PENDING_SLUG],
    [Yii::t('orders', 'In progress'), OrderStatus::IN_PROGRESS_SLUG],
    [Yii::t('orders', 'Completed'), OrderStatus::COMPLETED_SLUG],
    [Yii::t('orders', 'Canceled'), OrderStatus::CANCELED_SLUG],
    [Yii::t('orders', 'Error'), OrderStatus::FAIL_SLUG],
];
?>
<ul class="nav nav-tabs p-b">
    <?php foreach ($statusTabs as [$label, $tabStatus]): ?>
        <li<?= $activeStatus === $tabStatus ? ' class="active"' : '' ?>>
            <?= Html::a(
                    $label,
                    UrlHelper::buildUrl($route, $currentParams, ['status' => $tabStatus])
            ) ?>
        </li>
    <?php endforeach; ?>
    <li class="pull-right custom-search">
        <?= $this->render('_searchForm', [
            'searchFormAction' => $searchFormAction,
            'searchValue' => $searchValue,
            'searchField' => $searchField,
            'filter' => $filter,
        ]) ?>
    </li>
</ul>
