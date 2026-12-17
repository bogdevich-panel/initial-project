<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\IdSearchQuery;
use app\modules\orders\dto\LinkSearchQuery;
use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\dto\UsernameSearchQuery;
use InvalidArgumentException;
use LogicException;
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
     * @param Connection $db
     */
    public function __construct(Connection $db)
    {
        $this->db = $db;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersPage(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array
    {
        // читаем идентификаторы нужных для отображения заказов напрямую из индекса
        // это быстрее, чем offset по полной таблице (фуллскан и всё вот это вот)
        // (но всё ещё медленнее чем курсоры / next id)
        $idsQuery = $this->buildFilteredQuery($criteria)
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
        return (int)$this->buildFilteredQuery($criteria)->count('*', $this->db);
    }

    /**
     * {@inheritdoc}
     */
    public function iterateOrders(OrderSearchCriteria $criteria, int $batchSize = 1000): iterable
    {
        if ($batchSize < 1) {
            throw new InvalidArgumentException('Размер пакета должен быть положительным числом.');
        }

        $lastId = null;

        while (true) {
            $query = $this->buildFilteredQuery($criteria)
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

    /**
     * Строит отфильтрованный запрос заказов по критериям поиска.
     */
    private function buildFilteredQuery(OrderSearchCriteria $criteria): Query
    {
        $query = (new Query())
            ->from(['o' => '{{%orders}}']);

        if ($criteria->getStatus() !== null) {
            $query->andWhere(['o.status' => $criteria->getStatus()]);
        }

        if ($criteria->getServiceId() !== null) {
            $query->andWhere(['o.service_id' => $criteria->getServiceId()]);
        }

        if ($criteria->getMode() !== null) {
            $query->andWhere(['o.mode' => $criteria->getMode()]);
        }

        if ($criteria->getSearchQuery() !== null) {
            $this->applySearchQuery($query, $criteria->getSearchQuery());
        }

        return $query;
    }

    /**
     * Применяет поисковый запрос к выборке.
     */
    private function applySearchQuery(Query $query, SearchQuery $searchQuery): void
    {
        if ($searchQuery instanceof IdSearchQuery) {
            $this->applyIdSearch($query, $searchQuery->getId());
            return;
        }

        if ($searchQuery instanceof LinkSearchQuery) {
            $this->applyLinkSearch($query, $searchQuery->getLink());
            return;
        }

        if ($searchQuery instanceof UsernameSearchQuery) {
            $this->applyUsernameSearch($query, $searchQuery->getTokens());
            return;
        }

        throw new LogicException(sprintf('Неизвестный тип поискового запроса: "%s".', get_class($searchQuery)));
    }

    /**
     * Поиск по идентификатору заказа.
     */
    private function applyIdSearch(Query $query, int $id): void
    {
        $query->andWhere(['o.id' => $id]);
    }

    /**
     * Поиск по ссылке.
     */
    private function applyLinkSearch(Query $query, string $link): void
    {
        $query->andWhere(['like', 'o.link', $link]);
    }

    /**
     * Ищет заказы по имени или фамилии пользователя.
     *
     * @param string[] $tokens
     */
    private function applyUsernameSearch(Query $query, array $tokens): void
    {
        // тут не стал упарываться с fulltext
        // по хорошему надо либо fulltext и поиск по словам; либо триграммы делать; либо sphinx / аналоги прикручивать
        // (со ссылками так же)
        // иначе на больших объемах данных будет тормозить
        $userIdsQuery = (new Query())
            ->select('u.id')
            ->from(['u' => '{{%users}}']);

        foreach ($tokens as $token) {
            $userIdsQuery->andWhere([
                'or',
                ['like', 'u.first_name', $token],
                ['like', 'u.last_name', $token],
            ]);
        }

        $query->andWhere(['in', 'o.user_id', $userIdsQuery]);
    }
}
