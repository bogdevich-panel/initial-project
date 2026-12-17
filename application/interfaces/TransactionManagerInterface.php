<?php
declare(strict_types=1);

namespace app\interfaces;

/**
 * Интерфейс управления транзакциями.
 */
interface TransactionManagerInterface
{
    /**
     * Выполняет callback в транзакции.
     *
     * @param callable $callback
     * @return mixed результат callback
     */
    public function runInTransaction(callable $callback);
}
