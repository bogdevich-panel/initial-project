<?php

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderSearchRequestDto;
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
     * Возвращает список заказов с учётом поискового запроса.
     *
     * @param OrderSearchRequestDto $request
     * @param int $limit
     * @return Order[]
     */
    public function getOrders(OrderSearchRequestDto $request, int $limit = 10): array;

    /**
     * Возвращает количество заказов с учётом поискового запроса.
     *
     * @param OrderSearchRequestDto $request
     * @return int
     */
    public function getOrdersTotalCounter(OrderSearchRequestDto $request): int;
}
