<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\dto\Pagination;
use InvalidArgumentException;

/**
 * Результат сценария формирования списка заказов.
 */
final class OrdersListResult
{
    /**
     * @var OrderListRow[]
     */
    private $orders;

    /**
     * @var ServiceCounterCollection
     */
    private $serviceCounters;

    /**
     * @var Pagination
     */
    private $pagination;

    /**
     * @param OrderListRow[] $orders
     * @param ServiceCounterCollection $serviceCounters
     * @param Pagination $pagination
     */
    public function __construct(array $orders, ServiceCounterCollection $serviceCounters, Pagination $pagination)
    {
        foreach ($orders as $order) {
            if (!$order instanceof OrderListRow) {
                throw new InvalidArgumentException('Ожидается экземпляр ' . OrderListRow::class . '.');
            }
        }

        $this->orders = $orders;
        $this->serviceCounters = $serviceCounters;
        $this->pagination = $pagination;
    }

    /**
     * @return OrderListRow[]
     */
    public function getOrders(): array
    {
        return $this->orders;
    }

    /**
     * @return ServiceCounterCollection
     */
    public function getServiceCounters(): ServiceCounterCollection
    {
        return $this->serviceCounters;
    }

    /**
     * @return Pagination
     */
    public function getPagination(): Pagination
    {
        return $this->pagination;
    }
}
