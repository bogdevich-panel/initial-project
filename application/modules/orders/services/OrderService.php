<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\interfaces\OrderRepositoryInterface;
use app\modules\orders\interfaces\OrderServiceInterface;
use app\modules\orders\interfaces\ServiceCounterRepositoryInterface;
use yii\data\Pagination;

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
    public function getOrdersList(OrderSearchCriteria $criteria, int $page, int $perPage): OrdersListResult
    {
        $pagination = new Pagination([
            'defaultPageSize' => $perPage,
            'pageSizeLimit' => false,
            'totalCount' => $this->orderRepository->countOrders($criteria),
        ]);
        $pagination->setPage($page - 1, true);

        $rows = $this->orderRepository->getOrdersPage(
            $criteria,
            $pagination->getLimit(),
            $pagination->getOffset()
        );

        $serviceCounters = $this->serviceCounterRepository->getServiceCounters($criteria);
        $modeCounters = $this->serviceCounterRepository->getModeCounters($criteria);

        return new OrdersListResult($rows, $serviceCounters, $pagination, $modeCounters);
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable
    {
        return $this->orderRepository->iterateOrders($criteria);
    }
}
