<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterDto;
use app\modules\orders\models\Order;

/**
 * Интерфейс репозитория заказов.
 */
interface OrderRepositoryInterface
{
    /**
     * Возвращает все сервисы с количеством заказов по каждому.
     *
     * @return ServiceCounterDto[]
     */
    public function getOrdersByServiceCounters(): array;

    /**
     * Возвращает страницу заказов с учётом поискового запроса.
     *
     * @return Order[]
     */
    public function getOrders(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array;

    /**
     * Возвращает количество заказов с учётом поискового запроса.
     */
    public function getOrdersTotalCounter(OrderSearchCriteria $criteria): int;
}
