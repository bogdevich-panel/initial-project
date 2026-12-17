<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\interfaces\LabelableInterface;

/**
 * Поля поиска заказов.
 */
class OrderSearchField implements LabelableInterface
{
    const ID = 'id';
    const LINK = 'link';
    const USERNAME = 'username';

    const DEFAULT_FIELD = self::ID;

    /**
     * Допустимые поля поиска.
     *
     * @return string[]
     */
    public static function getValues(): array
    {
        return array_keys(self::getLabels());
    }

    /**
     * {@inheritdoc}
     */
    public static function getLabels(): array
    {
        return [
            self::ID => 'Order ID',
            self::LINK => 'Link',
            self::USERNAME => 'Username',
        ];
    }
}
