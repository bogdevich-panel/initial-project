<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\exceptions\InvalidSearchQueryException;

/**
 * Поисковый запрос: поле и значение поиска.
 *
 * Пара всегда заполнена целиком, невалидное состояние не сконструировать.
 */
final class SearchQuery
{
    /**
     * @var string
     */
    private $field;

    /**
     * @var string
     */
    private $value;

    /**
     * @param string $field поле поиска
     * @param string $value значение поиска
     *
     * @throws InvalidSearchQueryException
     */
    public function __construct(string $field, string $value)
    {
        if (!in_array($field, OrderSearchField::getValues(), true)) {
            throw new InvalidSearchQueryException(sprintf('Неизвестное поле поиска: "%s".', $field));
        }

        $value = trim($value);
        if ($value === '') {
            throw new InvalidSearchQueryException('Значение поиска не может быть пустым.');
        }

        $this->field = $field;
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getField(): string
    {
        return $this->field;
    }

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}
