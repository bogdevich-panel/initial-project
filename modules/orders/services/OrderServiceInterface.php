<?php

namespace app\modules\orders\services;

use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\dto\OrderSearchRequestDto;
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
     * Возвращает счетчик заказов с учётом фильтров и поиска.
     *
     * @param OrderSearchRequestDto $request
     * @return int
     */
    public function getOrdersTotalCounter(OrderSearchRequestDto $request): int;

    /**
     * Возвращает список заказов с пользователями и сервисами.
     *
     * @param OrderSearchRequestDto $request
     * @param int $limit
     * @return Order[]
     */
    public function getOrders(OrderSearchRequestDto $request, int $limit = 100): array;
}
