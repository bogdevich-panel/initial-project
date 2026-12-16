<?php

namespace app\modules\orders\collections;

use app\modules\orders\dto\ServiceCounterDto;

/**
 * Коллекция счётчиков заказов по сервисам.
 *
 * @implements \IteratorAggregate<int, ServiceCounterDto>
 */
class ServiceCounterCollection implements \IteratorAggregate, \Countable
{
    /**
     * @var ServiceCounterDto[]
     */
    private $items = [];

    /**
     * @param ServiceCounterDto[] $items
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            if (!$item instanceof ServiceCounterDto) {
                throw new \InvalidArgumentException('Ожидается экземпляр ' . ServiceCounterDto::class . '.');
            }

            $this->items[$item->getId()] = $item;
        }
    }

    /**
     * Возвращает счётчик по идентификатору сервиса.
     *
     * @param int $serviceId
     * @return ServiceCounterDto|null
     */
    public function getByServiceId(int $serviceId)
    {
        return $this->items[$serviceId] ?? null;
    }

    /**
     * Возвращает общее количество заказов по всем сервисам.
     *
     * @return int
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
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->items);
    }
}
