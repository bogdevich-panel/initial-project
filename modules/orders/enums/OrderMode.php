<?php
declare(strict_types=1);

namespace app\modules\orders\enums;

class OrderMode
{
    const MANUAL = 0;
    const AUTO = 1;

    const MANUAL_SLUG = 'manual';
    const AUTO_SLUG = 'auto';

    public static function idMap(): array
    {
        return [
            self::MANUAL_SLUG => self::MANUAL,
            self::AUTO_SLUG => self::AUTO,
        ];
    }

    public static function slugsMap(): array
    {
        return array_flip(self::idMap());
    }

    /**
     * Режимы заказа: код => название.
     *
     * @return array
     */
    public static function getLabels(): array
    {
        return [
            self::MANUAL => 'Manual',
            self::AUTO => 'Auto',
        ];
    }
}
