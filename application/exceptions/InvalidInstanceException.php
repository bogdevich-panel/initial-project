<?php
declare(strict_types=1);

namespace app\exceptions;

use InvalidArgumentException;
use Throwable;

/**
 * Исключение о неожиданном типе объекта в коллекции/результате.
 */
final class InvalidInstanceException extends InvalidArgumentException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    private const CATEGORY = 'app';
    private const KEY = 'error.invalid_instance';

    /**
     * @param string $expectedClass ожидаемый класс
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(string $expectedClass, int $code = 0, Throwable $previous = null)
    {
        $this->initTranslatableException(
            self::CATEGORY,
            self::KEY,
            ['class' => $expectedClass],
            $code,
            $previous
        );
    }
}
