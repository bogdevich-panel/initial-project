<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\enums\OrderStatus;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var OrderSearchState $searchState */

// готовим данные чуть заранее
// это генерация по константам, поэтому данные приходят не из контроллера, можем разобрать их на месте
$statusTabs = [
    [Yii::t('orders', 'status.all'), null],
];
foreach (OrderStatus::all() as $status) {
    $statusTabs[] = [Yii::t('orders', $status->getLabelKey()), $status->getSlug()];
}

?>
<ul class="nav nav-tabs p-b">
    <?php foreach ($statusTabs as [$label, $tabStatus]): ?>
        <li<?= $searchState->getStatus() === $tabStatus ? ' class="active"' : '' ?>>
            <?= Html::a(
                $label,
                UrlHelper::buildUrl($route, $searchState->withStatus($tabStatus))
            ) ?>
        </li>
    <?php endforeach; ?>
    <li class="pull-right custom-search">
        <?= $this->render('_searchForm', [
            'route' => $route,
            'searchState' => $searchState,
        ]) ?>
    </li>
</ul>
