<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use InvalidArgumentException;
use yii\data\Pagination;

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
     * @var ModeCounterCollection
     */
    private $modeCounters;

    /**
     * @var Pagination
     */
    private $pagination;

    /**
     * @param OrderListRow[] $orders
     * @param ServiceCounterCollection $serviceCounters
     * @param Pagination $pagination
     * @param ModeCounterCollection|null $modeCounters
     */
    public function __construct(
        array $orders,
        ServiceCounterCollection $serviceCounters,
        Pagination $pagination,
        ?ModeCounterCollection $modeCounters = null
    ) {
        foreach ($orders as $order) {
            if (!$order instanceof OrderListRow) {
                throw new InvalidArgumentException('Ожидается экземпляр ' . OrderListRow::class . '.');
            }
        }

        $this->orders = $orders;
        $this->serviceCounters = $serviceCounters;
        $this->pagination = $pagination;
        $this->modeCounters = $modeCounters !== null ? $modeCounters : new ModeCounterCollection();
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
     * @return ModeCounterCollection
     */
    public function getModeCounters(): ModeCounterCollection
    {
        return $this->modeCounters;
    }

    /**
     * @return Pagination
     */
    public function getPagination(): Pagination
    {
        return $this->pagination;
    }
}
