<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\IdSearchQuery;
use app\modules\orders\dto\LinkSearchQuery;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\dto\UsernameSearchQuery;
use app\modules\orders\exceptions\UnknownSearchQueryException;
use yii\db\Query;

/**
 * Общая логика построения запроса выборки заказов с учётом критериев поиска и фильтрации.
 *
 * Используется репозиториями, которым нужна одинаковая фильтрация заказов.
 */
trait BuildsOrderQueryTrait
{
    /**
     * Возвращает отфильтрованный запрос заказов.
     */
    private function buildOrderQuery(OrderSearchCriteria $criteria): Query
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

        throw new UnknownSearchQueryException(get_class($searchQuery));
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
