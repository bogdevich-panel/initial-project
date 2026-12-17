<?php
declare(strict_types=1);

namespace app\modules\orders\presenters;

use app\modules\orders\dto\OrderListItem;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\models\Order;
use Yii;
use yii\base\InvalidConfigException;

/**
 * Преобразует заказы в read-модели строк списка для отображения.
 */
class OrderListItemPresenter
{
    /**
     * @param Order[] $orders
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return OrderListItem[]
     * @throws InvalidConfigException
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
     * @param Order $order
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return OrderListItem
     * @throws InvalidConfigException
     */
    public function present(Order $order, ServiceCounterCollection $serviceCounters): OrderListItem
    {
        $formatter = Yii::$app->formatter;
        $dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
        $timeFormat = 'php:' . Yii::t('orders', 'H:i:s');

        $serviceCounter = $serviceCounters->getByServiceId($order->service_id);
        $statusLabelKey = $order->getStatusLabelKey();
        $modeLabelKey = $order->getModeLabelKey();

        return new OrderListItem(
            $order->id,
            $order->user !== null ? $order->user->getFullName() : '',
            $order->link,
            $order->quantity,
            $order->service !== null ? Yii::t('orders', $order->service->name) : '',
            $serviceCounter !== null ? $serviceCounter->getCount() : 0,
            $statusLabelKey !== null ? Yii::t('orders', $statusLabelKey) : '',
            $modeLabelKey !== null ? Yii::t('orders', $modeLabelKey) : '',
            $formatter->asDate($order->created_at, $dateFormat) ?? '',
            $formatter->asTime($order->created_at, $timeFormat) ?? ''
        );
    }
}
