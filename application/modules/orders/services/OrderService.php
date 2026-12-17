<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\interfaces\TransactionManagerInterface;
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
    public function getOrdersList(OrderSearchCriteria $criteria, Pagination $pagination): OrdersListResult
    {
        // так как у нас три запроса, ассемблирующих данные по каунтерам, списку заказов и счетчикам
        // лучше все три выполнить в одной транзакции, потому что если между ними произойдет какое-то изменение,
        // то данные на экране могут разойтись
        return $this->transactionManager->runInTransaction(
            function () use ($criteria, $pagination): OrdersListResult {
                $pagination->totalCount = $this->orderRepository->countOrders($criteria);

                $rows = $this->orderRepository->getOrdersPage(
                    $criteria,
                    $pagination->getLimit(),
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
}
