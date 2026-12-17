<?php
declare(strict_types=1);

namespace app\modules\orders;

use yii\base\InvalidConfigException;
use yii\base\Module as BaseModule;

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
    }
}
