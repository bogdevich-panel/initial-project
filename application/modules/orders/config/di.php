<?php
declare(strict_types=1);

use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\interfaces\OrderRepositoryInterface;
use app\modules\orders\interfaces\OrderServiceInterface;
use app\modules\orders\interfaces\ServiceCounterRepositoryInterface;
use app\modules\orders\presenters\OrderExportPresenter;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\repositories\OrderRepository;
use app\modules\orders\repositories\ServiceCounterRepository;
use app\modules\orders\services\OrderSearchResolver;
use app\modules\orders\services\OrderService;
use yii\di\Container;

/**
 * Определения зависимостей модуля orders для DI-контейнера.
 */
return [
    OrderRepositoryInterface::class => static function (): OrderRepository {
        return new OrderRepository(
            Yii::$app->db,
            (int)Yii::$app->params['ordersExportBatchSize']
        );
    },
    ServiceCounterRepositoryInterface::class => static function (): ServiceCounterRepository {
        return new ServiceCounterRepository(Yii::$app->db);
    },
    OrderServiceInterface::class => static function (Container $container): OrderService {
        return new OrderService(
            $container->get(OrderRepositoryInterface::class),
            $container->get(ServiceCounterRepositoryInterface::class)
        );
    },
    OrderSearchAssembler::class => static function (): OrderSearchAssembler {
        return new OrderSearchAssembler();
    },
    OrderSearchResolver::class => static function (Container $container): OrderSearchResolver {
        return new OrderSearchResolver($container->get(OrderSearchAssembler::class));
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
