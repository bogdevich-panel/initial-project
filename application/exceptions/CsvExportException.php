<?php
declare(strict_types=1);

namespace app\exceptions;

use RuntimeException;
use Throwable;

/**
 * Исключение при потоковом формировании CSV.
 */
final class CsvExportException extends RuntimeException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    public const KEY_OPEN_STREAM = 'error.csv_open';
    public const KEY_INVALID_ROW = 'error.csv_row';

    private const CATEGORY = 'app';

    /**
     * @param string $key ключ перевода
     * @param array<string, mixed> $params
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(string $key, array $params = [], int $code = 0, Throwable $previous = null)
    {
        $this->initTranslatableException(self::CATEGORY, $key, $params, $code, $previous);
    }
}
