<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\dto\PageRequest;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrdersListResult;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает страницу списка заказов вместе со счётчиками по сервисам и пагинацией.
     */
    public function getOrdersList(OrderSearchCriteria $criteria, PageRequest $pageRequest): OrdersListResult;
}
