<?php
declare(strict_types=1);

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
     */
    public function getOrderByServiceCounters(): ServiceCounterCollection;

    /**
     * Возвращает счетчик заказов с учётом фильтров и поиска.
     */
    public function getOrdersTotalCounter(OrderSearchRequestDto $request): int;

    /**
     * Возвращает список заказов с пользователями и сервисами.
     *
     * @return Order[]
     */
    public function getOrders(OrderSearchRequestDto $request, int $limit = 100): array;
}
