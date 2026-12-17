<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\dto\Pagination;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\presenters\OrderListItemPresenter;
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
     * @var OrderListItemPresenter
     */
    private $orderListItemPresenter;

    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param OrderListItemPresenter $orderListItemPresenter
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        OrderListItemPresenter $orderListItemPresenter
    ) {
        $this->orderRepository = $orderRepository;
        $this->orderListItemPresenter = $orderListItemPresenter;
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

        $orderItems = $this->orderListItemPresenter->presentMany($orders, $serviceCounters);

        return new OrdersListResult($orderItems, $serviceCounters, $pagination);
    }
}
