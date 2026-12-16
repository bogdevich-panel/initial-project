<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\OrderSearchRequestDto;
use app\modules\orders\dto\ServiceCounterDto;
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
    public function getOrders(OrderSearchRequestDto $request, int $limit = 10): array
    {
        return $this->buildOrdersQuery($request)
            ->with(['user', 'service'])
            ->orderBy(['o.id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersTotalCounter(OrderSearchRequestDto $request): int
    {
        return (int)$this->buildOrdersQuery($request)->count();
    }

    /**
     * Строит запрос заказов по поисковому запросу.
     */
    private function buildOrdersQuery(OrderSearchRequestDto $request): ActiveQuery
    {
        $query = Order::find()->alias('o');

        if ($request->getStatus() !== null) {
            $query->andWhere(['o.status' => $request->getStatus()]);
        }

        if ($request->getServiceId() !== null) {
            $query->andWhere(['o.service_id' => $request->getServiceId()]);
        }

        if ($request->getMode() !== null) {
            $query->andWhere(['o.mode' => $request->getMode()]);
        }

        $this->applySearch($query, $request);

        return $query;
    }

    /**
     * Применяет поиск по выбранному полю.
     */
    private function applySearch(ActiveQuery $query, OrderSearchRequestDto $request): void
    {
        $searchField = $request->getSearchField();
        $searchValue = $request->getSearchValue();

        if ($searchField === null || $searchValue === null || $searchValue === '') {
            return;
        }

        switch ($searchField) {
            case 'id':
                $query->andWhere(['o.id' => (int)$searchValue]);
                break;
            case 'link':
                $query->andWhere(['like', 'o.link', $searchValue]);
                break;
            case 'username':
                $this->applyUsernameSearch($query, $searchValue);
                break;
            default:
                throw new InvalidArgumentException(sprintf('Неизвестное поле поиска: "%s".', $searchField));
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
