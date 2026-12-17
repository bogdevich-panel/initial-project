<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\dto\ServiceCounterDto;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\exceptions\InvalidSearchQueryException;
use InvalidArgumentException;
use yii\db\Query;

/**
 * Репозиторий заказов.
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * {@inheritdoc}
     */
    public function getServiceCounters(): ServiceCounterCollection
    {
        // тут мы маппим описание сервисов и их каунтеры относительно количества заказов
        // можно было бы одним запросом посчитать, но два отдельных маленьких запроса быстрее
        // первый кандидат на кэширование, если по ТЗ у нас есть возможность отдавать данные с какой-то задержкой
        // (на текущей задаче и текущем объеме внедрять кэш не стал)
        $services = (new Query())
            ->select(['id', 'name'])
            ->from('{{%services}}')
            ->indexBy('id')
            ->all();

        $counters = (new Query())
            ->select(['count' => 'COUNT(*)'])
            ->from('{{%orders}}')
            ->groupBy('service_id')
            ->indexBy('service_id')
            ->column();

        $serviceCounters = [];
        foreach ($services as $id => $service) {
            $serviceCounters[] = new ServiceCounterDto(
                (int)$service['id'],
                (string)$service['name'],
                (int)($counters[$id] ?? 0)
            );
        }

        return new ServiceCounterCollection($serviceCounters);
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
            ->all();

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
        return (int)$this->buildFilteredQuery($criteria)->count();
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
        if (trim($searchValue) === '') {
            throw new InvalidSearchQueryException(
                sprintf(
                    'значение поиска по полю "%s" не содержит значимых символов.',
                    $searchQuery->getField()
                )
            );
        }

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
                throw new InvalidArgumentException(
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
        $tokens = preg_split('/\s+/', trim($searchValue), -1, PREG_SPLIT_NO_EMPTY);
        if ($tokens === false || $tokens === []) {
            throw new InvalidSearchQueryException(
                sprintf('значение поиска по полю "%s" не содержит слов.', OrderSearchField::USERNAME)
            );
        }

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
