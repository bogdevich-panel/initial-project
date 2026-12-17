<?php
declare(strict_types=1);

namespace app\modules\orders\exceptions;

use yii\web\UnprocessableEntityHttpException;

/**
 * Ошибка валидации параметров поиска и фильтрации заказов (HTTP 422).
 */
final class OrderSearchValidationException extends UnprocessableEntityHttpException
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
