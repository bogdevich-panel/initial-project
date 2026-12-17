<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\exceptions\InvalidSearchQueryException;

/**
 * Поисковый запрос по идентификатору заказа.
 */
final class IdSearchQuery extends SearchQuery
{
    /**
     * @var int
     */
    private $id;

    /**
     * @param string $value идентификатор заказа
     *
     * @throws InvalidSearchQueryException
     */
    public function __construct(string $value)
    {
        $value = trim($value);
        if ($value === '') {
            throw new InvalidSearchQueryException('Значение поиска не может быть пустым.');
        }

        if (!preg_match('/^[1-9]\d*$/', $value)) {
            throw new InvalidSearchQueryException('Идентификатор заказа должен быть положительным целым числом.');
        }

        $id = (int)$value;
        if ((string)$id !== $value) {
            throw new InvalidSearchQueryException('Идентификатор заказа должен быть положительным целым числом.');
        }

        $this->id = $id;
    }

    /**
     * {@inheritdoc}
     */
    public function getField(): string
    {
        return OrderSearchField::ID;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }
}
