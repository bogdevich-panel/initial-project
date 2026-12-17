<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\exceptions\InvalidSearchQueryException;

/**
 * Интерфейс репозитория заказов.
 */
interface OrderRepositoryInterface
{
    /**
     * Возвращает все сервисы с количеством заказов по каждому.
     */
    public function getServiceCounters(): ServiceCounterCollection;

    /**
     * Возвращает страницу заказов с учётом поискового запроса.
     *
     * @return OrderListRow[]
     *
     * @throws InvalidSearchQueryException
     */
    public function getOrdersPage(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array;

    /**
     * Возвращает количество заказов с учётом поискового запроса.
     *
     * @throws InvalidSearchQueryException
     */
    public function countOrders(OrderSearchCriteria $criteria): int;
}
