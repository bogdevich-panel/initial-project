<?php

namespace app\modules\orders\repositories;

use app\modules\orders\dto\ServiceCounterDto;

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
     * Возвращает общий счетчик заказов
     *
     * @return int
     */
    public function getOrdersTotalCounter(): int;
}
