<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\dto\OrderSearchRequest;
use app\modules\orders\enums\OrderStatus;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use yii\web\NotFoundHttpException;

/**
 * Разбирает query-параметры списка заказов в критерии поиска и состояние для представления.
 */
final class OrderSearchResolver
{
    /**
     * @var OrderSearchAssembler
     */
    private $searchAssembler;

    /**
     * @param OrderSearchAssembler $searchAssembler
     */
    public function __construct(OrderSearchAssembler $searchAssembler)
    {
        $this->searchAssembler = $searchAssembler;
    }

    /**
     * @param array<string, mixed> $queryParams
     *
     * @return OrderSearchRequest
     *
     * @throws OrderSearchValidationException
     * @throws NotFoundHttpException
     */
    public function resolve(array $queryParams): OrderSearchRequest
    {
        $status = $queryParams['status'] ?? null;
        if (
            is_string($status)
            && $status !== ''
            && $status !== 'all'
            && OrderStatus::fromSlug($status) === null
        ) {
            throw new NotFoundHttpException();
        }

        $form = OrderSearchForm::fromQueryParams($queryParams);
        if (!$form->validate()) {
            throw new OrderSearchValidationException($form->getFirstErrors());
        }

        return new OrderSearchRequest(
            $this->searchAssembler->toSearchCriteria($form),
            $this->searchAssembler->toSearchState($form)
        );
    }
}
