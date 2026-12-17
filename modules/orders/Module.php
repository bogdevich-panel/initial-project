<?php
declare(strict_types=1);

namespace app\modules\orders;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Module as BaseModule;
use yii\web\Application as WebApplication;

/**
 * Модуль заказов
 */
class Module extends BaseModule implements BootstrapInterface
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
     * @return int
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * {@inheritdoc}
     */
    public function bootstrap($app): void
    {
        Yii::$container->setSingletons(require __DIR__ . '/config/di.php');

        if ($app instanceof WebApplication) {
            $app->getUrlManager()->addRules(require __DIR__ . '/config/routes.php');
        }
    }
}
