<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\dto\Pagination;
use app\modules\orders\models\Order;
use InvalidArgumentException;

/**
 * Результат сценария формирования списка заказов.
 */
final class OrdersListResult
{
    /**
     * @var Order[]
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
     * @param Order[] $orders
     * @param ServiceCounterCollection $serviceCounters
     * @param Pagination $pagination
     */
    public function __construct(array $orders, ServiceCounterCollection $serviceCounters, Pagination $pagination)
    {
        foreach ($orders as $order) {
            if (!$order instanceof Order) {
                throw new InvalidArgumentException('Ожидается экземпляр ' . Order::class . '.');
            }
        }

        $this->orders = $orders;
        $this->serviceCounters = $serviceCounters;
        $this->pagination = $pagination;
    }

    /**
     * @return Order[]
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
