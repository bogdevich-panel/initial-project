<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\dto\Pagination;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\exceptions\InvalidSearchQueryException;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\repositories\OrderRepositoryInterface;
use Yii;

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
        try {
            $totalCount = $this->orderRepository->countOrders($criteria);
            $pagination = new Pagination($pageRequest, $totalCount);

            $rows = $this->orderRepository->getOrdersPage(
                $criteria,
                $pagination->getPerPage(),
                $pagination->getOffset()
            );
        } catch (InvalidSearchQueryException $e) {
            Yii::warning(sprintf('Некорректный поисковый запрос: %s', $e->getMessage()), __METHOD__);

            return new OrdersListResult(
                [],
                new ServiceCounterCollection(),
                new Pagination($pageRequest, 0)
            );
        }

        $serviceCounters = $this->orderRepository->getServiceCounters();
        $orderItems = $this->orderListItemPresenter->presentMany($rows, $serviceCounters);

        return new OrdersListResult($orderItems, $serviceCounters, $pagination);
    }
}
