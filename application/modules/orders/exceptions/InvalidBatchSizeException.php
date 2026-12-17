<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use app\exceptions\TranslatableExceptionInterface;
use app\exceptions\TranslatableExceptionTrait;
use InvalidArgumentException;
use Throwable;

/**
 * Исключение о некорректном размере пакета при итерации заказов.
 */
final class InvalidBatchSizeException extends InvalidArgumentException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    private const CATEGORY = 'orders';
    private const KEY = 'error.batch_size';

    /**
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(int $code = 0, Throwable $previous = null)
    {
        $this->initTranslatableException(self::CATEGORY, self::KEY, [], $code, $previous);
    }
}
