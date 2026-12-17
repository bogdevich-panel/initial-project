<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\repositories\OrderRepositoryInterface;

/**
 * Сервис заказов.
 */
class OrderService implements OrderServiceInterface
{
    /**
     * @var OrderRepositoryInterface
     */
    private $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrderByServiceCounters(): ServiceCounterCollection
    {
        return new ServiceCounterCollection(
            $this->orderRepository->getOrdersByServiceCounters()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersTotalCounter(OrderSearchCriteria $criteria): int
    {
        return $this->orderRepository->getOrdersTotalCounter($criteria);
    }

    /**
     * {@inheritdoc}
     */
    public function getOrders(OrderSearchCriteria $criteria, int $limit = 100, int $offset = 0): array
    {
        return $this->orderRepository->getOrders($criteria, $limit, $offset);
    }
}
