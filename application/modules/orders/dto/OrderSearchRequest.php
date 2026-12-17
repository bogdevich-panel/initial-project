<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * Результат разбора и валидации параметров поиска/фильтрации заказа.
 */
final class OrderSearchRequest
{
    /**
     * @var OrderSearchCriteria
     */
    private $criteria;

    /**
     * @var OrderSearchState
     */
    private $state;

    /**
     * @param OrderSearchCriteria $criteria
     * @param OrderSearchState $state
     */
    public function __construct(OrderSearchCriteria $criteria, OrderSearchState $state)
    {
        $this->criteria = $criteria;
        $this->state = $state;
    }

    /**
     * @return OrderSearchCriteria
     */
    public function getCriteria(): OrderSearchCriteria
    {
        return $this->criteria;
    }

    /**
     * @return OrderSearchState
     */
    public function getState(): OrderSearchState
    {
        return $this->state;
    }
}
