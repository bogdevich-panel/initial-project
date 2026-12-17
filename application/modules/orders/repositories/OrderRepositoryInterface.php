<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;

/**
 * Интерфейс репозитория заказов.
 */
interface OrderRepositoryInterface
{
    /**
     * Возвращает страницу заказов с учётом поискового запроса.
     *
     * @return OrderListRow[]
     */
    public function getOrdersPage(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array;

    /**
     * Возвращает количество заказов с учётом поискового запроса.
     */
    public function countOrders(OrderSearchCriteria $criteria): int;

    /**
     * Возвращает все заказы, подходящие под критерии, в виде итератора.
     *
     * @return iterable|OrderListRow[]
     */
    public function iterateOrders(OrderSearchCriteria $criteria, int $batchSize = 1000): iterable;
}
