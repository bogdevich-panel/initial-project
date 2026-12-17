<?php
declare(strict_types=1);

use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\repositories\OrderRepository;
use app\modules\orders\repositories\OrderRepositoryInterface;
use app\modules\orders\repositories\ServiceCounterRepository;
use app\modules\orders\repositories\ServiceCounterRepositoryInterface;
use app\modules\orders\services\OrderExportService;
use app\modules\orders\services\OrderExportServiceInterface;
use app\modules\orders\services\OrderService;
use app\modules\orders\services\OrderServiceInterface;

/**
 * Определения зависимостей модуля orders для DI-контейнера.
 */
return [
    OrderRepositoryInterface::class => OrderRepository::class,
    OrderRepository::class => function (): OrderRepository {
        return new OrderRepository(Yii::$app->db);
    },
    ServiceCounterRepositoryInterface::class => ServiceCounterRepository::class,
    ServiceCounterRepository::class => function (): ServiceCounterRepository {
        return new ServiceCounterRepository(Yii::$app->db);
    },
    OrderServiceInterface::class => OrderService::class,
    OrderExportServiceInterface::class => OrderExportService::class,
    OrderExportService::class => function (): OrderExportService {
        return new OrderExportService(
            Yii::$container->get(OrderServiceInterface::class),
            Yii::$container->get(OrderListItemPresenter::class)
        );
    },
    OrderListItemPresenter::class => function (): OrderListItemPresenter {
        return new OrderListItemPresenter(
            Yii::$app->get('formatter'),
            Yii::$app->get('i18n')
        );
    },
];
