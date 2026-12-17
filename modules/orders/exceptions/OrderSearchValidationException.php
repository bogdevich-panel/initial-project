<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use InvalidArgumentException;

/**
 * Ошибка валидации параметров поиска и фильтрации заказов.
 */
final class OrderSearchValidationException extends InvalidArgumentException
{
    /**
     * @var array<string, string>
     */
    private $errors;

    /**
     * @param array<string, string> $errors ошибки валидации: атрибут => сообщение
     */
    public function __construct(array $errors)
    {
        $this->errors = $errors;

        parent::__construct(implode(' ', $errors));
    }

    /**
     * Ошибки валидации по атрибутам формы.
     *
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
