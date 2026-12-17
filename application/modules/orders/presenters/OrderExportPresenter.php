<?php
declare(strict_types=1);

namespace app\modules\orders\presenters;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\ServiceCounterCollection;
use InvalidArgumentException;
use yii\i18n\I18n;

/**
 * Преобразует заказы в заголовки и строки CSV-выгрузки.
 */
final class OrderExportPresenter
{
    /**
     * @var OrderListItemPresenter
     */
    private $orderListItemPresenter;

    /**
     * @var I18n
     */
    private $i18n;

    /**
     * @var string
     */
    private $language;

    /**
     * @param OrderListItemPresenter $orderListItemPresenter
     * @param I18n $i18n
     * @param string $language
     */
    public function __construct(
        OrderListItemPresenter $orderListItemPresenter,
        I18n $i18n,
        string $language
    ) {
        $this->orderListItemPresenter = $orderListItemPresenter;
        $this->i18n = $i18n;
        $this->language = $language;
    }

    /**
     * Возвращает локализованные заголовки CSV-файла.
     *
     * @return array<int, string>
     */
    public function getHeaders(): array
    {
        return [
            $this->translate('column.id'),
            $this->translate('column.user'),
            $this->translate('column.link'),
            $this->translate('column.quantity'),
            $this->translate('column.service'),
            $this->translate('column.status'),
            $this->translate('column.mode'),
            $this->translate('column.created'),
        ];
    }

    /**
     * Преобразует строки выборки заказов в строки CSV.
     *
     * @param iterable|OrderListRow[] $orders
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return iterable
     */
    public function presentRows(iterable $orders, ServiceCounterCollection $serviceCounters): iterable
    {
        foreach ($orders as $order) {
            if (!$order instanceof OrderListRow) {
                throw new InvalidArgumentException('Ожидается экземпляр ' . OrderListRow::class . '.');
            }

            $item = $this->orderListItemPresenter->present($order, $serviceCounters);

            yield [
                $item->getId(),
                $item->getUserName(),
                $item->getLink(),
                $item->getQuantity(),
                $item->getServiceName(),
                $item->getStatusLabel(),
                $item->getModeLabel(),
                $item->getCreatedDate() . ' ' . $item->getCreatedTime(),
            ];
        }
    }

    /**
     * Переводит сообщение из категории orders.
     */
    private function translate(string $message): string
    {
        return $this->i18n->translate('orders', $message, [], $this->language);
    }
}
