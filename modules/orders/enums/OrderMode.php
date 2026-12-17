<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\enums\AbstractEnum;

/**
 * Режимы заказа.
 */
class OrderMode extends AbstractEnum
{
    const MANUAL = 0;
    const AUTO = 1;

    /**
     * {@inheritdoc}
     */
    protected static function definitions(): array
    {
        return [
            self::MANUAL => [
                self::KEY_SLUG => 'manual',
                self::KEY_LABEL => 'mode.manual',
            ],
            self::AUTO => [
                self::KEY_SLUG => 'auto',
                self::KEY_LABEL => 'mode.auto',
            ],
        ];
    }
}
