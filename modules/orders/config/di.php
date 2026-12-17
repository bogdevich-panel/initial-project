<?php
declare(strict_types=1);

use app\interfaces\TransactionManagerInterface;
use app\modules\orders\presenters\OrderExportPresenter;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\repositories\OrderRepository;
use app\modules\orders\repositories\OrderRepositoryInterface;
use app\modules\orders\repositories\ServiceCounterRepository;
use app\modules\orders\repositories\ServiceCounterRepositoryInterface;
use app\modules\orders\services\OrderExportService;
use app\modules\orders\services\OrderExportServiceInterface;
use app\modules\orders\services\OrderService;
use app\modules\orders\services\OrderServiceInterface;
use yii\di\Container;

/**
 * Определения зависимостей модуля orders для DI-контейнера.
 */
return [
    OrderRepositoryInterface::class => static function (): OrderRepository {
        return new OrderRepository(Yii::$app->db);
    },
    ServiceCounterRepositoryInterface::class => static function (): ServiceCounterRepository {
        return new ServiceCounterRepository(Yii::$app->db);
    },
    OrderServiceInterface::class => static function (Container $container): OrderService {
        return new OrderService(
            $container->get(OrderRepositoryInterface::class),
            $container->get(ServiceCounterRepositoryInterface::class),
            $container->get(TransactionManagerInterface::class)
        );
    },
    OrderExportServiceInterface::class => static function (Container $container): OrderExportService {
        return new OrderExportService($container->get(OrderServiceInterface::class));
    },
    OrderListItemPresenter::class => static function (): OrderListItemPresenter {
        return new OrderListItemPresenter(
            Yii::$app->get('formatter'),
            Yii::$app->get('i18n'),
            Yii::$app->language
        );
    },
    OrderExportPresenter::class => static function (Container $container): OrderExportPresenter {
        return new OrderExportPresenter(
            $container->get(OrderListItemPresenter::class),
            Yii::$app->get('i18n'),
            Yii::$app->language
        );
    },
];
