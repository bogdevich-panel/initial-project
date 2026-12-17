<?php
declare(strict_types=1);

namespace app\exceptions;

/**
 * Исключение, сообщение которого хранится как ключ перевода с параметрами.
 *
 * Позволяет слоям приложения не зависеть от компонента переводов:
 * текст сообщения формируется уже на уровне представления/обработки ошибок.
 */
interface TranslatableExceptionInterface
{
    /**
     * Категория перевода (например, "app" или "orders").
     */
    public function getMessageCategory(): string;

    /**
     * Ключ перевода сообщения.
     */
    public function getMessageKey(): string;

    /**
     * Параметры подстановки в сообщение.
     *
     * @return array<string, mixed>
     */
    public function getMessageParams(): array;
}
