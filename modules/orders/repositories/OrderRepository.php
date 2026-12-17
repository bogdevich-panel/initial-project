<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\dto\ServiceCounterDto;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\models\Order;
use InvalidArgumentException;
use yii\db\ActiveQuery;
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
    public function getOrders(OrderSearchCriteria $criteria, int $limit = 10): array
    {
        return $this->buildOrdersQuery($criteria)
            ->with(['user', 'service'])
            ->orderBy(['o.id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersTotalCounter(OrderSearchCriteria $criteria): int
    {
        return (int)$this->buildOrdersQuery($criteria)->count();
    }

    /**
     * Строит запрос заказов по критериям поиска.
     */
    private function buildOrdersQuery(OrderSearchCriteria $criteria): ActiveQuery
    {
        $query = Order::find()->alias('o');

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
    private function applySearch(ActiveQuery $query, OrderSearchCriteria $criteria): void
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
    private function applySearchQuery(ActiveQuery $query, SearchQuery $searchQuery): void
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
    private function applyUsernameSearch(ActiveQuery $query, string $searchValue): void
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
