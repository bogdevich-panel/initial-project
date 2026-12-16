<?php

namespace app\modules\orders\dto;

/**
 * DTO счётчика заказов по сервису.
 */
class ServiceCounterDto
{
    /**
     * Идентификатор сервиса
     *
     * @var int
     */
    private $id;

    /**
     * Наименование сервиса
     *
     * @var string
     */
    private $name;

    /**
     * Счетчик всех заказов для данного сервиса
     *
     * @var int
     */
    private $count;

    /**
     * @param int $id
     * @param string $name
     * @param int $count
     */
    public function __construct(int $id, string $name, int $count)
    {
        $this->id = $id;
        $this->name = $name;
        $this->count = $count;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return int
     */
    public function getCount(): int
    {
        return $this->count;
    }
}
