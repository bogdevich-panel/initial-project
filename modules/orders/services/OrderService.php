<?php

namespace app\modules\orders\services;

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\dto\OrderSearchRequestDto;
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

    /**
     * {@inheritdoc}
     */
    public function getOrdersTotalCounter(OrderSearchRequestDto $request): int
    {
        return $this->orderRepository->getOrdersTotalCounter($request);
    }

    /**
     * {@inheritdoc}
     */
    public function getOrders(OrderSearchRequestDto $request, int $limit = 100): array
    {
        return $this->orderRepository->getOrders($request, $limit);
    }
}
