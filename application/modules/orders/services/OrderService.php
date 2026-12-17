<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\dto\Pagination;
use app\interfaces\TransactionManagerInterface;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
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
     * @var TransactionManagerInterface
     */
    private $transactionManager;

    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param ServiceCounterRepositoryInterface $serviceCounterRepository
     * @param TransactionManagerInterface $transactionManager
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ServiceCounterRepositoryInterface $serviceCounterRepository,
        TransactionManagerInterface $transactionManager
    ) {
        $this->orderRepository = $orderRepository;
        $this->serviceCounterRepository = $serviceCounterRepository;
        $this->transactionManager = $transactionManager;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersList(OrderSearchCriteria $criteria, PageRequest $pageRequest): OrdersListResult
    {
        // так как у нас три запроса, ассемблирующих данные по каунтерам, списку заказов и счетчикам
        // лучше все три выполнить в одной транзакции, потому что если между ними произойдет какое-то изменение,
        // то данные на экране могут разойтись
        return $this->transactionManager->runInTransaction(
            function () use ($criteria, $pageRequest): OrdersListResult {
                $totalCount = $this->orderRepository->countOrders($criteria);
                $pagination = new Pagination($pageRequest, $totalCount);

                $rows = $this->orderRepository->getOrdersPage(
                    $criteria,
                    $pagination->getPerPage(),
                    $pagination->getOffset()
                );

                $serviceCounters = $this->serviceCounterRepository->getServiceCounters($criteria);
                $modeCounters = $this->serviceCounterRepository->getModeCounters($criteria);

                return new OrdersListResult($rows, $serviceCounters, $pagination, $modeCounters);
            }
        );
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable
    {
        return $this->orderRepository->iterateOrders($criteria);
    }

    /**
     * {@inheritdoc}
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection
    {
        return $this->serviceCounterRepository->getServiceCounters($criteria);
    }
}
