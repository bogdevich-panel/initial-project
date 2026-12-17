<?php
declare(strict_types=1);

namespace app\interfaces;

/**
 * Интерфейс для объектов, которые умеют отдавать параметры маршрута.
 */
interface RouteParamsInterface
{
    /**
     * Возвращает параметры состояния для маршрута.
     *
     * @return array<string, mixed>
     */
    public function toRouteParams(): array;
}
