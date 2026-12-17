<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\enums\AbstractEnum;

/**
 * Поля поиска заказов.
 */
class OrderSearchField extends AbstractEnum
{
    const ID = 'id';
    const LINK = 'link';
    const USERNAME = 'username';

    const DEFAULT_FIELD = self::ID;

    /**
     * {@inheritdoc}
     */
    protected static function definitions(): array
    {
        return [
            self::ID => [
                self::KEY_SLUG => self::ID,
                self::KEY_LABEL => 'search_field.id',
            ],
            self::LINK => [
                self::KEY_SLUG => self::LINK,
                self::KEY_LABEL => 'search_field.link',
            ],
            self::USERNAME => [
                self::KEY_SLUG => self::USERNAME,
                self::KEY_LABEL => 'search_field.username',
            ],
        ];
    }
}
