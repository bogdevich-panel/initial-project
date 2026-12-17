<?php
declare(strict_types=1);

namespace app\modules\orders;

use app\modules\orders\repositories\OrderRepository;
use app\modules\orders\repositories\OrderRepositoryInterface;
use app\modules\orders\services\OrderService;
use app\modules\orders\services\OrderServiceInterface;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Module as BaseModule;
use yii\web\Application;

/**
 * Orders module.
 *
 * Routes start with the module ID, e.g. `index.php?r=orders` or `orders/default/index`.
 */
class Module extends BaseModule
{
    /**
     * @var string Layout used by the module's controllers.
     * A relative name is resolved against the module's views/layouts directory,
     * so this points to modules/orders/views/layouts/main.php.
     */
    public $layout = 'main';

    /**
     * @var int Количество заказов на странице списка.
     */
    public $perPage = 100;

    /**
     * {@inheritdoc}
     */
    public function init(): void
    {
        parent::init();

        if (!is_int($this->perPage) || $this->perPage < 1) {
            throw new InvalidConfigException('Свойство perPage модуля orders должно быть положительным целым числом.');
        }

        Yii::$container->setSingleton(
            OrderRepositoryInterface::class,
            OrderRepository::class
        );

        Yii::$container->setSingleton(
            OrderServiceInterface::class,
            OrderService::class
        );

        if (Yii::$app instanceof Application) {
            $routes = require __DIR__ . '/config/routes.php';
            Yii::$app->getUrlManager()->addRules($routes, false);
        }
    }
}
