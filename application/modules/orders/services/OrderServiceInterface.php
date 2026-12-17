<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\ServiceCounterCollection;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает страницу списка заказов вместе со счётчиками по сервисам и пагинацией.
     */
    public function getOrdersList(OrderSearchCriteria $criteria, PageRequest $pageRequest): OrdersListResult;

    /**
     * Возвращает все заказы, подходящие под критерии, в виде итератора.
     *
     * @return iterable|OrderListRow[]
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable;

    /**
     * Возвращает счётчики заказов по сервисам с учётом фильтров и поиска.
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection;
}
