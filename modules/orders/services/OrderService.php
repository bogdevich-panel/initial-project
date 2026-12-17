<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\dto\Pagination;
use app\modules\orders\dto\OrdersListResult;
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
    public function getOrdersList(OrderSearchCriteria $criteria, PageRequest $pageRequest): OrdersListResult
    {
        $totalCount = $this->orderRepository->getOrdersTotalCounter($criteria);
        $pagination = new Pagination($pageRequest, $totalCount);

        $orders = $this->orderRepository->getOrders(
            $criteria,
            $pagination->getPerPage(),
            $pagination->getOffset()
        );

        $serviceCounters = new ServiceCounterCollection(
            $this->orderRepository->getOrdersByServiceCounters()
        );

        return new OrdersListResult($orders, $serviceCounters, $pagination);
    }
}
