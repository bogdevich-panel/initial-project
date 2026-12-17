<?php
declare(strict_types=1);

namespace app\services;

use app\exceptions\TranslatableExceptionInterface;
use Throwable;
use yii\i18n\I18n;

/**
 * Переводит сообщения исключений на уровне представления/обработки ошибок.
 */
final class ExceptionMessageTranslator
{
    /**
     * @var I18n
     */
    private $i18n;

    /**
     * @var string
     */
    private $language;

    /**
     * @param I18n $i18n
     * @param string $language
     */
    public function __construct(I18n $i18n, string $language)
    {
        $this->i18n = $i18n;
        $this->language = $language;
    }

    /**
     * Возвращает переведённое сообщение исключения.
     *
     * Для исключений с ключом перевода используется i18n-категория исключения,
     * для остальных — текст сообщения как есть (например, уже переведённые
     * сообщения валидаторов Yii).
     */
    public function translate(Throwable $exception): string
    {
        if ($exception instanceof TranslatableExceptionInterface) {
            return $this->i18n->translate(
                $exception->getMessageCategory(),
                $exception->getMessageKey(),
                $exception->getMessageParams(),
                $this->language
            );
        }

        return $exception->getMessage();
    }
}
