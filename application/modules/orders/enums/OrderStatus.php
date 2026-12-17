<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\enums\AbstractEnum;

/**
 * Статусы заказа.
 */
class OrderStatus extends AbstractEnum
{
    const PENDING = 0;
    const IN_PROGRESS = 1;
    const COMPLETED = 2;
    const CANCELED = 3;
    const FAIL = 4;

    /**
     * {@inheritdoc}
     */
    protected static function definitions(): array
    {
        return [
            self::PENDING => [
                self::KEY_SLUG => 'pending',
                self::KEY_LABEL => 'status.pending',
            ],
            self::IN_PROGRESS => [
                self::KEY_SLUG => 'in_progress',
                self::KEY_LABEL => 'status.in_progress',
            ],
            self::COMPLETED => [
                self::KEY_SLUG => 'completed',
                self::KEY_LABEL => 'status.completed',
            ],
            self::CANCELED => [
                self::KEY_SLUG => 'canceled',
                self::KEY_LABEL => 'status.canceled',
            ],
            self::FAIL => [
                self::KEY_SLUG => 'fail',
                self::KEY_LABEL => 'status.fail',
            ],
        ];
    }
}
