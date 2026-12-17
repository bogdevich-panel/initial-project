<?php
declare(strict_types=1);

namespace app\modules\orders\presenters;

use app\modules\orders\dto\OrderListItem;
use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use yii\i18n\Formatter;
use yii\i18n\I18n;

/**
 * Преобразует строки выборки заказов в read-модели для отображения.
 */
class OrderListItemPresenter
{
    /**
     * @var Formatter
     */
    private $formatter;

    /**
     * @var I18n
     */
    private $i18n;

    /**
     * @var string
     */
    private $language;

    /**
     * @param Formatter $formatter
     * @param I18n $i18n
     * @param string $language
     */
    public function __construct(Formatter $formatter, I18n $i18n, string $language)
    {
        $this->formatter = $formatter;
        $this->i18n = $i18n;
        $this->language = $language;
    }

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
     * @param ServiceCounterCollection|null $serviceCounters счётчики нужны только для отображения списка
     *
     * @return OrderListItem
     */
    public function present(OrderListRow $order, ?ServiceCounterCollection $serviceCounters = null): OrderListItem
    {
        $dateFormat = 'php:' . $this->translate('format.date');
        $timeFormat = 'php:' . $this->translate('format.time');

        $serviceCounter = $serviceCounters !== null
            ? $serviceCounters->getByServiceId($order->getServiceId())
            : null;
        $status = OrderStatus::fromId($order->getStatus());
        $mode = OrderMode::fromId($order->getMode());
        $serviceName = $order->getServiceName();

        return new OrderListItem(
            $order->getId(),
            $order->getFullName(),
            $order->getLink(),
            $order->getQuantity(),
            $serviceName,
            $serviceCounter !== null ? $serviceCounter->getCount() : 0,
            $status !== null ? $this->translate($status->getLabelKey()) : '',
            $mode !== null ? $this->translate($mode->getLabelKey()) : '',
            (string)$this->formatter->asDate($order->getCreatedAt(), $dateFormat),
            (string)$this->formatter->asTime($order->getCreatedAt(), $timeFormat)
        );
    }

    /**
     * Переводит сообщение из категории orders.
     */
    private function translate(string $message): string
    {
        return $this->i18n->translate('orders', $message, [], $this->language);
    }
}
