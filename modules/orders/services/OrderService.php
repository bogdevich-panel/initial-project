<?php

namespace app\modules\orders\services;

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\models\Order;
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

    /**
     * @param OrderRepositoryInterface $orderRepository
     */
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

    public function getOrdersTotalCounter(): int
    {
        return $this->orderRepository->getOrdersTotalCounter();
    }

    /**
     * {@inheritdoc}
     */
    public function getOrders(int $limit = 10): array
    {
        return Order::find()
            ->with(['user', 'service'])
            ->limit($limit)
            ->all();
    }
}
