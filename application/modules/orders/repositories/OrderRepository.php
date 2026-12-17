<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\interfaces\OrderRepositoryInterface;
use InvalidArgumentException;
use yii\db\Connection;
use yii\db\Query;

/**
 * Репозиторий заказов.
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * @var Connection
     */
    private $db;

    /**
     * @var OrderQueryBuilder
     */
    private $queryBuilder;

    /**
     * @var int
     */
    private $exportBatchSize;

    /**
     * @param Connection $db
     * @param OrderQueryBuilder|null $queryBuilder
     * @param int $exportBatchSize
     */
    public function __construct(Connection $db, ?OrderQueryBuilder $queryBuilder = null, int $exportBatchSize = 1000)
    {
        $this->db = $db;
        $this->queryBuilder = $queryBuilder !== null ? $queryBuilder : new OrderQueryBuilder();
        $this->exportBatchSize = $exportBatchSize;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersPage(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array
    {
        // читаем идентификаторы нужных для отображения заказов напрямую из индекса
        // это быстрее, чем offset по полной таблице (фуллскан и всё вот это вот)
        // (но всё ещё медленнее чем курсоры / next id)
        $idsQuery = $this->queryBuilder->build($criteria)
            ->select('o.id')
            ->orderBy(['o.id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset);

        $rows = (new Query())
            ->select([
                'o.id',
                'o.link',
                'o.quantity',
                'o.service_id',
                'service_name' => 's.name',
                'o.status',
                'o.mode',
                'o.created_at',
                'u.first_name',
                'u.last_name',
            ])
            ->from(['o' => '{{%orders}}'])
            ->innerJoin(['page_ids' => $idsQuery], 'page_ids.id = o.id')
            ->leftJoin(['u' => '{{%users}}'], 'u.id = o.user_id')
            ->leftJoin(['s' => '{{%services}}'], 's.id = o.service_id')
            ->orderBy(['o.id' => SORT_DESC])
            ->all($this->db);

        $orders = [];
        foreach ($rows as $row) {
            $orders[] = $this->createOrderRow($row);
        }

        return $orders;
    }

    /**
     * {@inheritdoc}
     */
    public function countOrders(OrderSearchCriteria $criteria): int
    {
        return (int)$this->queryBuilder->build($criteria)->count('*', $this->db);
    }

    /**
     * {@inheritdoc}
     */
    public function iterateOrders(OrderSearchCriteria $criteria, ?int $batchSize = null): iterable
    {
        $batchSize = $batchSize !== null ? $batchSize : $this->exportBatchSize;
        if ($batchSize < 1) {
            throw new InvalidArgumentException('Размер пакета должен быть положительным числом.');
        }

        $lastId = null;

        while (true) {
            $query = $this->queryBuilder->build($criteria)
                ->select([
                    'o.id',
                    'o.link',
                    'o.quantity',
                    'o.service_id',
                    'service_name' => 's.name',
                    'o.status',
                    'o.mode',
                    'o.created_at',
                    'u.first_name',
                    'u.last_name',
                ])
                ->leftJoin(['u' => '{{%users}}'], 'u.id = o.user_id')
                ->leftJoin(['s' => '{{%services}}'], 's.id = o.service_id')
                ->orderBy(['o.id' => SORT_DESC])
                ->limit($batchSize);

            // выгрузка, в отличие от паджинации, работает по last_id, что позволяет безболезненно уходить в сколь угодно глубокий offset
            if ($lastId !== null) {
                $query->andWhere(['<', 'o.id', $lastId]);
            }

            $rows = $query->all($this->db);
            if ($rows === []) {
                break;
            }

            // отдаем yield и ждем итерации на той стороне
            foreach ($rows as $row) {
                $lastId = (int)$row['id'];
                yield $this->createOrderRow($row);
            }

            if (count($rows) < $batchSize) {
                break;
            }
        }
    }

    /**
     * Преобразует строку выборки в read-модель заказа.
     *
     * @param array<string, mixed> $row
     */
    private function createOrderRow(array $row): OrderListRow
    {
        return new OrderListRow(
            (int)$row['id'],
            (int)$row['service_id'],
            (string)($row['first_name'] ?? ''),
            (string)($row['last_name'] ?? ''),
            (string)$row['link'],
            (int)$row['quantity'],
            $row['service_name'] !== null ? (string)$row['service_name'] : '',
            (int)$row['status'],
            (int)$row['mode'],
            (int)$row['created_at']
        );
    }
}
