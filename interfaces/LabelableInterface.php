<?php
declare(strict_types=1);

namespace app\interfaces;

/**
 * Интерфейс для классов, предоставляющих карту названий.
 */
interface LabelableInterface
{
    /**
     * Возвращает карту "значение => название".
     *
     * @return array<int|string, string>
     */
    public static function getLabels(): array;
}
