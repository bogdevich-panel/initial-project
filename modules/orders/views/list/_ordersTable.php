<?php declare(strict_types=1);

use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\models\Order;

/** @var yii\web\View $this */
/** @var Order[] $orders */
/** @var ServiceCounterCollection $serviceCountersCollection */
/** @var string $route */
/** @var OrderSearchState $searchState */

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
                'serviceCountersCollection' => $serviceCountersCollection,
                'searchState' => $searchState,
                'route' => $route,
            ]) ?>
        </th>
        <th><?= Yii::t('orders', 'Status') ?></th>
        <th class="dropdown-th">
            <?= $this->render('_modeFilter', [
                'searchState' => $searchState,
                'route' => $route,
            ]) ?>
        </th>
        <th><?= Yii::t('orders', 'Created') ?></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <?= $this->render('_orderRow', [
            'order' => $order,
            'serviceCountersCollection' => $serviceCountersCollection,
        ]) ?>
    <?php endforeach; ?>
    </tbody>
</table>
