<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * DTO счётчика заказов по режиму.
 */
final class ModeCounterDto
{
    /**
     * Идентификатор режима
     *
     * @var int
     */
    private $id;

    /**
     * Счетчик заказов для данного режима
     *
     * @var int
     */
    private $count;

    /**
     * @param int $id
     * @param int $count
     */
    public function __construct(int $id, int $count)
    {
        $this->id = $id;
        $this->count = $count;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCount(): int
    {
        return $this->count;
    }
}
