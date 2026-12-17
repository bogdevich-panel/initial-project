<?php
declare(strict_types=1);

namespace app\modules\orders\interfaces;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrdersListResult;
use yii\data\Pagination;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает страницу списка заказов вместе со счётчиками по сервисам и пагинацией.
     */
    public function getOrdersList(OrderSearchCriteria $criteria, Pagination $pagination): OrdersListResult;

    /**
     * Возвращает все заказы, подходящие под критерии, в виде итератора.
     *
     * @return iterable|OrderListRow[]
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable;
}
