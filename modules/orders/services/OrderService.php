<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\dto\Pagination;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\repositories\OrderRepositoryInterface;
use app\modules\orders\repositories\ServiceCounterRepositoryInterface;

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
     * @var ServiceCounterRepositoryInterface
     */
    private $serviceCounterRepository;

    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param ServiceCounterRepositoryInterface $serviceCounterRepository
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ServiceCounterRepositoryInterface $serviceCounterRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->serviceCounterRepository = $serviceCounterRepository;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersList(OrderSearchCriteria $criteria, PageRequest $pageRequest): OrdersListResult
    {
        $totalCount = $this->orderRepository->countOrders($criteria);
        $pagination = new Pagination($pageRequest, $totalCount);

        $rows = $this->orderRepository->getOrdersPage(
            $criteria,
            $pagination->getPerPage(),
            $pagination->getOffset()
        );

        $serviceCounters = $this->serviceCounterRepository->getServiceCounters();

        return new OrdersListResult($rows, $serviceCounters, $pagination);
    }
}
