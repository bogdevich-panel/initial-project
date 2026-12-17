<?php declare(strict_types=1);

use app\modules\orders\dto\OrderListItem;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\ServiceCounterCollection;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var OrderListItem[] $orders */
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
        <tr>
            <td>
                <?= $order->getId() ?>
            </td>
            <td>
                <?= Html::encode($order->getUserName()) ?>
            </td>
            <td class="link">
                <?= Html::encode($order->getLink()) ?>
            </td>
            <td>
                <?= $order->getQuantity() ?>
            </td>
            <td class="service">
                <span class="label-id">
                    <?= $order->getServiceCount() ?>
                </span>
                <?= Html::encode($order->getServiceName()) ?>
            </td>
            <td>
                <?= Html::encode($order->getStatusLabel()) ?>
            </td>
            <td>
                <?= Html::encode($order->getModeLabel()) ?>
            </td>
            <td>
                <span class="nowrap"><?= Html::encode($order->getCreatedDate()) ?></span>
                <span class="nowrap"><?= Html::encode($order->getCreatedTime()) ?></span>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
