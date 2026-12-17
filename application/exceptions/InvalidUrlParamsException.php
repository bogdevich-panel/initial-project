<?php
declare(strict_types=1);

namespace app\exceptions;

use InvalidArgumentException;
use Throwable;

/**
 * Исключение о некорректных параметрах маршрута.
 */
final class InvalidUrlParamsException extends InvalidArgumentException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    private const CATEGORY = 'app';
    private const KEY = 'error.url_params';

    /**
     * @param string $expectedClass ожидаемый класс параметров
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
