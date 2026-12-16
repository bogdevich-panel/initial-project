<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\interfaces\LabelableInterface;

class OrderStatus implements LabelableInterface
{
    const PENDING = 0;
    const IN_PROGRESS = 1;
    const COMPLETED = 2;
    const CANCELED = 3;
    const FAIL = 4;

    const PENDING_SLUG = 'pending';
    const IN_PROGRESS_SLUG = 'in_progress';
    const COMPLETED_SLUG = 'completed';
    const CANCELED_SLUG = 'canceled';
    const FAIL_SLUG = 'fail';

    /**
     * @return array<string, int>
     */
    public static function idMap(): array
    {
        return [
            self::PENDING_SLUG => self::PENDING,
            self::IN_PROGRESS_SLUG => self::IN_PROGRESS,
            self::COMPLETED_SLUG => self::COMPLETED,
            self::CANCELED_SLUG => self::CANCELED,
            self::FAIL_SLUG => self::FAIL,
        ];
    }

    /**
     * Статусы заказа: код => название.
     *
     * @return array<int, string>
     */
    public static function getLabels(): array
    {
        return [
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In progress',
            self::COMPLETED => 'Completed',
            self::CANCELED => 'Canceled',
            self::FAIL => 'Fail',
        ];
    }
}
