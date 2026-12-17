<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use app\exceptions\TranslatableExceptionInterface;
use app\exceptions\TranslatableExceptionTrait;
use LogicException;
use Throwable;

/**
 * Исключение о неизвестном типе поискового запроса.
 */
final class UnknownSearchQueryException extends LogicException implements TranslatableExceptionInterface
{
    use TranslatableExceptionTrait;

    private const CATEGORY = 'orders';
    private const KEY = 'error.unknown_query';

    /**
     * @param string $queryClass класс поискового запроса
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(string $queryClass, int $code = 0, Throwable $previous = null)
    {
        $this->initTranslatableException(
            self::CATEGORY,
            self::KEY,
            ['class' => $queryClass],
            $code,
            $previous
        );
    }
}
