<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use app\exceptions\TranslatableExceptionInterface;
use app\exceptions\TranslatableExceptionTrait;
use InvalidArgumentException;
use Throwable;

/**
 * Некорректный поисковый запрос, который невозможно применить к выборке.
 */
final class InvalidSearchQueryException extends InvalidArgumentException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    public const KEY_EMPTY_VALUE = 'error.search.empty';
    public const KEY_TOO_LONG = 'error.search.too_long';
    public const KEY_ID_INVALID = 'error.search.id_invalid';
    public const KEY_UNKNOWN_FIELD = 'error.search.unknown_field';
    public const KEY_NO_WORDS = 'error.search.no_words';

    private const CATEGORY = 'orders';

    /**
     * @param string $key ключ перевода
     * @param array<string, mixed> $params параметры подстановки
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(string $key, array $params = [], int $code = 0, Throwable $previous = null)
    {
        $this->initTranslatableException(self::CATEGORY, $key, $params, $code, $previous);
    }
}
