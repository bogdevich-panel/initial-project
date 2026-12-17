<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\dto\ServiceCounterDto;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\models\Order;
use InvalidArgumentException;
use yii\db\Expression;
use yii\db\Query;

/**
 * Репозиторий заказов.
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * {@inheritdoc}
     */
    public function getOrdersByServiceCounters(): array
    {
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
            $serviceCounters[$id] = new ServiceCounterDto(
                (int)$service['id'],
                (string)$service['name'],
                (int)($counters[$id] ?? 0)
            );
        }

        return $serviceCounters;
    }

    /**
     * {@inheritdoc}
     */
    public function getOrders(OrderSearchCriteria $criteria, int $limit = 10, int $offset = 0): array
    {
        $idsQuery = $this->buildFilteredQuery($criteria)
            ->select('o.id')
            ->orderBy(['o.id' => SORT_DESC])
            ->limit($limit)
            ->offset($offset);

        return Order::find()
            ->alias('o')
            ->select(['o.*'])
            ->innerJoin(['page_ids' => $idsQuery], 'page_ids.id = o.id')
            ->with(['user', 'service'])
            ->orderBy(['o.id' => SORT_DESC])
            ->all();
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersTotalCounter(OrderSearchCriteria $criteria): int
    {
        return (int)$this->buildFilteredQuery($criteria)->count();
    }

    /**
     * Строит отфильтрованный запрос заказов по критериям поиска.
     */
    private function buildFilteredQuery(OrderSearchCriteria $criteria): Query
    {
        $query = (new Query())
            ->from(['o' => Order::tableName()]);

        if ($criteria->getStatus() !== null) {
            $query->andWhere(['o.status' => $criteria->getStatus()]);
        }

        if ($criteria->getServiceId() !== null) {
            $query->andWhere(['o.service_id' => $criteria->getServiceId()]);
        }

        if ($criteria->getMode() !== null) {
            $query->andWhere(['o.mode' => $criteria->getMode()]);
        }

        $this->applySearch($query, $criteria);

        return $query;
    }

    /**
     * Применяет поиск по выбранному полю.
     */
    private function applySearch(Query $query, OrderSearchCriteria $criteria): void
    {
        $searchQuery = $criteria->getSearchQuery();

        if ($searchQuery === null) {
            return;
        }

        $this->applySearchQuery($query, $searchQuery);
    }

    /**
     * Применяет поисковый запрос к выборке.
     */
    private function applySearchQuery(Query $query, SearchQuery $searchQuery): void
    {
        switch ($searchQuery->getField()) {
            case OrderSearchField::ID:
                $query->andWhere(['o.id' => (int)$searchQuery->getValue()]);
                break;
            case OrderSearchField::LINK:
                $query->andWhere(['like', 'o.link', $searchQuery->getValue()]);
                break;
            case OrderSearchField::USERNAME:
                $this->applyUsernameSearch($query, $searchQuery->getValue());
                break;
            default:
                throw new InvalidArgumentException(
                    sprintf('Неизвестное поле поиска: "%s".', $searchQuery->getField())
                );
        }
    }

    /**
     * Ищет заказы по имени или фамилии пользователя.
     */
    private function applyUsernameSearch(Query $query, string $searchValue): void
    {
        $userIdsQuery = (new Query())
            ->select('u.id')
            ->from(['u' => '{{%users}}'])
            ->where([
                'or',
                ['like', 'u.first_name', $searchValue],
                ['like', 'u.last_name', $searchValue],
                ['like', new Expression("CONCAT(u.first_name, ' ', u.last_name)"), $searchValue],
            ]);

        $query->andWhere(['in', 'o.user_id', $userIdsQuery]);
    }
}
