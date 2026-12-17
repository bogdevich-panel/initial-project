<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\exceptions\InvalidSearchQueryException;

/**
 * Поисковый запрос по имени или фамилии пользователя.
 */
final class UsernameSearchQuery extends SearchQuery
{
    /**
     * @var string[]
     */
    private $tokens;

    /**
     * @param string $value значение поиска
     *
     * @throws InvalidSearchQueryException
     */
    public function __construct(string $value)
    {
        $value = self::normalizeStringValue($value);

        // разбиваем строку на токены по whitespace, чтобы иметь возможность искать штуки вроде Doe John, когда в базе John Doe
        $tokens = preg_split('/\s+/u', $value, -1, PREG_SPLIT_NO_EMPTY);
        if ($tokens === false || $tokens === []) {
            throw new InvalidSearchQueryException(
                InvalidSearchQueryException::KEY_NO_WORDS,
                ['field' => OrderSearchField::USERNAME]
            );
        }

        $this->tokens = $tokens;
    }

    /**
     * {@inheritdoc}
     */
    public function getField(): string
    {
        return OrderSearchField::USERNAME;
    }

    /**
     * @return string[]
     */
    public function getTokens(): array
    {
        return $this->tokens;
    }
}
