<?php
declare(strict_types=1);

namespace app\modules\orders\interfaces;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrdersListResult;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает страницу списка заказов вместе со счётчиками и пагинацией.
     *
     * @param int $page номер страницы, начиная с 1
     * @param int $perPage количество записей на странице
     */
    public function getOrdersList(OrderSearchCriteria $criteria, int $page, int $perPage): OrdersListResult;

    /**
     * Возвращает все заказы, подходящие под критерии, в виде итератора.
     *
     * @return iterable|OrderListRow[]
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable;
}
