<?php
declare(strict_types=1);

namespace app\exceptions;

use Throwable;

/**
 * Реализация TranslatableExceptionInterface для наследников стандартных исключений.
 */
trait TranslatableExceptionTrait
{
    /**
     * @var string
     */
    private $messageCategory;

    /**
     * @var string
     */
    private $messageKey;

    /**
     * @var array<string, mixed>
     */
    private $messageParams = [];

    /**
     * Инициализирует сообщение-ключ и вызывает конструктор родительского исключения.
     *
     * @param string $category категория перевода
     * @param string $key ключ перевода
     * @param array<string, mixed> $params параметры подстановки
     * @param int $code код исключения
     * @param Throwable|null $previous предыдущее исключение
     */
    protected function initTranslatableException(
        string $category,
        string $key,
        array $params = [],
        int $code = 0,
        Throwable $previous = null
    ): void {
        $this->messageCategory = $category;
        $this->messageKey = $key;
        $this->messageParams = $params;

        parent::__construct($key, $code, $previous);
    }

    /**
     * {@inheritdoc}
     */
    public function getMessageCategory(): string
    {
        return $this->messageCategory;
    }

    /**
     * {@inheritdoc}
     */
    public function getMessageKey(): string
    {
        return $this->messageKey;
    }

    /**
     * {@inheritdoc}
     */
    public function getMessageParams(): array
    {
        return $this->messageParams;
    }
}
