<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

use app\interfaces\LabelableInterface;

class OrderMode implements LabelableInterface
{
    const MANUAL = 0;
    const AUTO = 1;

    const MANUAL_SLUG = 'manual';
    const AUTO_SLUG = 'auto';

    /**
     * @return array<string, int>
     */
    public static function idMap(): array
    {
        return [
            self::MANUAL_SLUG => self::MANUAL,
            self::AUTO_SLUG => self::AUTO,
        ];
    }

    /**
     * Режимы заказа: код => название.
     *
     * @return array<int, string>
     */
    public static function getLabels(): array
    {
        return [
            self::MANUAL => 'Manual',
            self::AUTO => 'Auto',
        ];
    }
}
