<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\exceptions\InvalidSearchQueryException;

/**
 * Поисковый запрос с провалидированным значением.
 *
 * Конкретный тип запроса определяется полем поиска.
 */
abstract class SearchQuery
{
    /**
     * Максимальная длина строкового значения поиска.
     */
    private const MAX_VALUE_LENGTH = 300;

    /**
     * @return string поле поиска
     */
    abstract public function getField(): string;

    /**
     * Создаёт поисковый запрос для указанного поля.
     *
     * @param string $field поле поиска
     * @param string $value значение поиска
     *
     * @throws InvalidSearchQueryException
     */
    public static function create(string $field, string $value): self
    {
        switch ($field) {
            case OrderSearchField::ID:
                return new IdSearchQuery($value);
            case OrderSearchField::LINK:
                return new LinkSearchQuery($value);
            case OrderSearchField::USERNAME:
                return new UsernameSearchQuery($value);
            default:
                throw new InvalidSearchQueryException(
                    InvalidSearchQueryException::KEY_UNKNOWN_FIELD,
                    ['field' => $field]
                );
        }
    }

    /**
     * Общая нормализация и проверка строкового значения поиска.
     *
     * @throws InvalidSearchQueryException
     */
    protected static function normalizeStringValue(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            throw new InvalidSearchQueryException(InvalidSearchQueryException::KEY_EMPTY_VALUE);
        }

        if (mb_strlen($value, 'UTF-8') > self::MAX_VALUE_LENGTH) {
            throw new InvalidSearchQueryException(
                InvalidSearchQueryException::KEY_TOO_LONG,
                ['max' => self::MAX_VALUE_LENGTH]
            );
        }

        return $value;
    }
}
