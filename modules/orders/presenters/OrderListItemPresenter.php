<?php
declare(strict_types=1);

namespace app\modules\orders\presenters;

use app\modules\orders\dto\OrderListItem;
use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use Yii;

/**
 * Преобразует строки выборки заказов в read-модели для отображения.
 */
class OrderListItemPresenter
{
    /**
     * @param OrderListRow[] $orders
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return OrderListItem[]
     */
    public function presentMany(array $orders, ServiceCounterCollection $serviceCounters): array
    {
        $items = [];
        foreach ($orders as $order) {
            $items[] = $this->present($order, $serviceCounters);
        }

        return $items;
    }

    /**
     * @param OrderListRow $order
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return OrderListItem
     */
    public function present(OrderListRow $order, ServiceCounterCollection $serviceCounters): OrderListItem
    {
        $formatter = Yii::$app->formatter;
        $dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
        $timeFormat = 'php:' . Yii::t('orders', 'H:i:s');

        $serviceCounter = $serviceCounters->getByServiceId($order->getServiceId());
        $status = OrderStatus::fromId($order->getStatus());
        $mode = OrderMode::fromId($order->getMode());
        $serviceName = $order->getServiceName();

        return new OrderListItem(
            $order->getId(),
            $order->getFullName(),
            $order->getLink(),
            $order->getQuantity(),
            $serviceName !== '' ? Yii::t('orders', $serviceName) : '',
            $serviceCounter !== null ? $serviceCounter->getCount() : 0,
            $status !== null ? Yii::t('orders', $status->getLabelKey()) : '',
            $mode !== null ? Yii::t('orders', $mode->getLabelKey()) : '',
            (string)$formatter->asDate($order->getCreatedAt(), $dateFormat),
            (string)$formatter->asTime($order->getCreatedAt(), $timeFormat)
        );
    }
}
