<?php

namespace app\modules\orders\repositories;

/**
 * Интерфейс репозитория заказов.
 */
interface OrderRepositoryInterface
{
    /**
     * Возвращает все сервисы с количеством заказов по каждому.
     *
     * @return array<int, array{id: int, name: string, count: int}>
     */
    public function getServiceCounters(): array;
}
