<?php
declare(strict_types=1);

namespace app\modules\orders;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Module as BaseModule;
use yii\web\Application as WebApplication;

/**
 * Orders module.
 *
 * Routes start with the module ID, e.g. `index.php?r=orders` or `orders/default/index`.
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
