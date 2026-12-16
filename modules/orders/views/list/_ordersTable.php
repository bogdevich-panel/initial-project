<?php declare(strict_types=1);

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\models\Order;

/** @var yii\web\View $this */
/** @var Order[] $orders */
/** @var ServiceCounterCollection $serviceCounters */
/** @var int $totalOrdersByServiceCount */
/** @var array $filter */
/** @var string $route */
/** @var array $currentParams */
/** @var yii\i18n\Formatter $formatter */
/** @var string $dateFormat */
/** @var string $timeFormat */
?>
<table class="table order-table">
    <thead>
    <tr>
        <th><?= Yii::t('orders', 'ID') ?></th>
        <th><?= Yii::t('orders', 'User') ?></th>
        <th><?= Yii::t('orders', 'Link') ?></th>
        <th><?= Yii::t('orders', 'Quantity') ?></th>
        <th class="dropdown-th">
            <?= $this->render('_serviceFilter', [
                'serviceCounters' => $serviceCounters,
                'totalOrdersByServiceCount' => $totalOrdersByServiceCount,
                'filter' => $filter,
                'route' => $route,
                'currentParams' => $currentParams,
            ]) ?>
        </th>
        <th><?= Yii::t('orders', 'Status') ?></th>
        <th class="dropdown-th">
            <?= $this->render('_modeFilter', [
                'filter' => $filter,
                'route' => $route,
                'currentParams' => $currentParams,
            ]) ?>
        </th>
        <th><?= Yii::t('orders', 'Created') ?></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <?= $this->render('_orderRow', [
            'order' => $order,
            'serviceCounters' => $serviceCounters,
            'formatter' => $formatter,
            'dateFormat' => $dateFormat,
            'timeFormat' => $timeFormat,
        ]) ?>
    <?php endforeach; ?>
    </tbody>
</table>
