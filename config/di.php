<?php
declare(strict_types=1);

use app\modules\orders\repositories\OrderRepository;
use app\modules\orders\repositories\OrderRepositoryInterface;
use app\modules\orders\services\OrderService;
use app\modules\orders\services\OrderServiceInterface;

/**
 * Определения зависимостей приложения для DI-контейнера.
 *
 * Подключается из конфигураций web, console и test.
 */
return [
    OrderRepositoryInterface::class => OrderRepository::class,
    OrderServiceInterface::class => OrderService::class,
];
