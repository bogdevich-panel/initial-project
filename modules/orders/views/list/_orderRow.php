<?php declare(strict_types=1);

use app\modules\orders\dto\OrderListItem;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var OrderListItem $order */
?>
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
