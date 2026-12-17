<?php
declare(strict_types=1);

namespace app\db;

use app\interfaces\TransactionManagerInterface;
use yii\db\Connection;

/**
 * Менеджер транзакций поверх Yii DB Connection.
 */
final class TransactionManager implements TransactionManagerInterface
{
    /**
     * @var Connection
     */
    private $db;

    /**
     * @param Connection $db
     */
    public function __construct(Connection $db)
    {
        $this->db = $db;
    }

    /**
     * {@inheritdoc}
     */
    public function runInTransaction(callable $callback)
    {
        return $this->db->transaction($callback);
    }
}
