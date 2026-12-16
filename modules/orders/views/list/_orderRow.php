<?php declare(strict_types=1);

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\models\Order;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Order $order */
/** @var ServiceCounterCollection $serviceCounters */
/** @var yii\i18n\Formatter $formatter */
/** @var string $dateFormat */
/** @var string $timeFormat */

$createdAt = (int)$order->created_at;
$serviceCounter = $serviceCounters->getByServiceId((int)$order->service_id);
?>
<tr>
    <td>
        <?= (int)$order->id ?>
    </td>
    <td>
        <?= $order->user !== null ? Html::encode($order->user->getFullName()) : '' ?>
    </td>
    <td class="link">
        <?= Html::encode($order->link) ?>
    </td>
    <td>
        <?= (int)$order->quantity ?>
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
