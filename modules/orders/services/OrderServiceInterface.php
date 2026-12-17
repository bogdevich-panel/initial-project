<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\models\Order;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает коллекцию счётчиков заказов по сервисам.
     */
    public function getOrderByServiceCounters(): ServiceCounterCollection;

    /**
     * Возвращает счетчик заказов с учётом фильтров и поиска.
     */
    public function getOrdersTotalCounter(OrderSearchCriteria $criteria): int;

    /**
     * Возвращает список заказов с пользователями и сервисами.
     *
     * @return Order[]
     */
    public function getOrders(OrderSearchCriteria $criteria, int $limit = 100): array;
}
