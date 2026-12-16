<?php

namespace app\modules\orders\services;

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\models\Order;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Возвращает коллекцию счётчиков заказов по сервисам.
     *
     * @return ServiceCounterCollection
     */
    public function getOrderByServiceCounters(): ServiceCounterCollection;

    /**
     * Возвращает счетчик для корректной пагинации
     *
     * @return int
     */
    public function getOrdersTotalCounter(): int;

    /**
     * Возвращает список заказов с пользователями и сервисами.
     *
     * @param int $limit
     * @return Order[]
     */
    public function getOrders(int $limit = 10): array;
}
