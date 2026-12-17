<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use ArrayIterator;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use Traversable;

/**
 * Коллекция счётчиков заказов по режимам.
 *
 * @implements IteratorAggregate<int, ModeCounterDto>
 */
final class ModeCounterCollection implements IteratorAggregate, Countable
{
    /**
     * @var ModeCounterDto[]
     */
    private $items = [];

    /**
     * @param ModeCounterDto[] $items
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            if (!$item instanceof ModeCounterDto) {
                throw new InvalidArgumentException('Ожидается экземпляр ' . ModeCounterDto::class . '.');
            }

            $this->items[$item->getId()] = $item;
        }
    }

    /**
     * Возвращает счётчик по идентификатору режима.
     */
    public function getByModeId(int $modeId): ?ModeCounterDto
    {
        return $this->items[$modeId] ?? null;
    }

    /**
     * Возвращает количество заказов для режима (0, если счётчика нет).
     */
    public function getCount(int $modeId): int
    {
        $item = $this->getByModeId($modeId);

        return $item !== null ? $item->getCount() : 0;
    }

    /**
     * Возвращает общее количество заказов по всем режимам.
     */
    public function getTotal(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getCount();
        }

        return $total;
    }

    /**
     * {@inheritdoc}
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * {@inheritdoc}
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }
}
