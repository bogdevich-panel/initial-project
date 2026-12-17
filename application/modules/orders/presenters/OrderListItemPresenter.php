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
     * @var string формат даты в синтаксисе PHP date()
     */
    private $dateFormat;

    /**
     * @var string формат времени в синтаксисе PHP date()
     */
    private $timeFormat;

    /**
     * @var array<int, string> подписи статусов по идентификатору
     */
    private $statusLabels = [];

    /**
     * @var array<int, string> подписи режимов по идентификатору
     */
    private $modeLabels = [];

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

        $this->dateFormat = 'php:' . $this->translate('format.date');
        $this->timeFormat = 'php:' . $this->translate('format.time');

        foreach (OrderStatus::all() as $status) {
            $this->statusLabels[(int)$status->getId()] = $this->translate($status->getLabelKey());
        }

        foreach (OrderMode::all() as $mode) {
            $this->modeLabels[(int)$mode->getId()] = $this->translate($mode->getLabelKey());
        }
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
        $serviceCounter = $serviceCounters !== null
            ? $serviceCounters->getByServiceId($order->getServiceId())
            : null;
        $serviceName = $order->getServiceName();

        return new OrderListItem(
            $order->getId(),
            $order->getFullName(),
            $order->getLink(),
            $order->getQuantity(),
            $serviceName,
            $serviceCounter !== null ? $serviceCounter->getCount() : 0,
            $this->statusLabels[$order->getStatus()] ?? '',
            $this->modeLabels[$order->getMode()] ?? '',
            (string)$this->formatter->asDate($order->getCreatedAt(), $this->dateFormat),
            (string)$this->formatter->asTime($order->getCreatedAt(), $this->timeFormat)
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
