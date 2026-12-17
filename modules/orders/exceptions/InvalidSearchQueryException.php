<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use InvalidArgumentException;

/**
 * Некорректный поисковый запрос, который невозможно применить к выборке.
 */
final class InvalidSearchQueryException extends InvalidArgumentException
{
}
