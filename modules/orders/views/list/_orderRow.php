<?php declare(strict_types=1);

use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\models\Order;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Order $order */
/** @var ServiceCounterCollection $serviceCountersCollection */

$formatter = Yii::$app->formatter;
$dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
$timeFormat = 'php:' . Yii::t('orders', 'H:i:s');

$createdAt = $order->created_at;
$serviceCounter = $serviceCountersCollection->getByServiceId($order->service_id);
?>
<tr>
    <td>
        <?= $order->id ?>
    </td>
    <td>
        <?= $order->user !== null ? Html::encode($order->user->getFullName()) : '' ?>
    </td>
    <td class="link">
        <?= Html::encode($order->link) ?>
    </td>
    <td>
        <?= $order->quantity ?>
    </td>
    <td class="service">
        <span class="label-id">
            <?= $serviceCounter !== null ? $serviceCounter->getCount() : 0 ?>
        </span>
        <?= $order->service !== null ? Html::encode(Yii::t('orders', $order->service->name)) : '' ?>
    </td>
    <td>
        <?= $order->getStatusLabel() !== null ? Html::encode(Yii::t('orders', $order->getStatusLabel())) : '' ?>
    </td>
    <td>
        <?= $order->getModeLabel() !== null ? Html::encode(Yii::t('orders', $order->getModeLabel())) : '' ?>
    </td>
    <td>
        <span class="nowrap"><?= Html::encode($formatter->asDate($createdAt, $dateFormat)) ?></span>
        <span class="nowrap"><?= Html::encode($formatter->asTime($createdAt, $timeFormat)) ?></span>
    </td>
</tr>
