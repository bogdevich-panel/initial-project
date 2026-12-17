<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\enums\OrderSearchField;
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
            $orders[] = new OrderListRow(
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
        $searchValue = $searchQuery->getValue();

        switch ($searchQuery->getField()) {
            case OrderSearchField::ID:
                $this->applyIdSearch($query, $searchValue);
                break;
            case OrderSearchField::LINK:
                $this->applyLinkSearch($query, $searchValue);
                break;
            case OrderSearchField::USERNAME:
                $this->applyUsernameSearch($query, $searchValue);
                break;
            default:
                throw new LogicException(
                    sprintf('Неизвестное поле поиска: "%s".', $searchQuery->getField())
                );
        }
    }

    /**
     * Поиск по идентификатору заказа.
     */
    private function applyIdSearch(Query $query, string $searchValue): void
    {
        $query->andWhere(['o.id' => (int)$searchValue]);
    }

    /**
     * Поиск по ссылке.
     */
    private function applyLinkSearch(Query $query, string $searchValue): void
    {
        $query->andWhere(['like', 'o.link', $searchValue]);
    }

    /**
     * Ищет заказы по имени или фамилии пользователя.
     */
    private function applyUsernameSearch(Query $query, string $searchValue): void
    {
        // разбиваем строку на токены по whitespace, чтобы иметь возможность искать штуки вроде Doe John, когда в базе John Doe
        $tokens = preg_split('/\s+/', $searchValue, -1, PREG_SPLIT_NO_EMPTY) ?: [];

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
