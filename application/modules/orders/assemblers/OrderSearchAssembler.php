<?php
declare(strict_types=1);

namespace app\modules\orders\assemblers;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use app\modules\orders\forms\OrderSearchForm;

/**
 * Собирает DTO поиска (критерии для сервиса и состояние для представления)
 * из провалидированной входной формы.
 */
final class OrderSearchAssembler
{
    /**
     * Строит состояние поиска для шаблонов.
     */
    public function toSearchState(OrderSearchForm $form): OrderSearchState
    {
        $values = $this->normalize($form);

        return new OrderSearchState(
            $values['statusSlug'],
            $values['serviceId'],
            $values['modeSlug'],
            $values['searchField'],
            $values['searchValue']
        );
    }

    /**
     * Строит критерии запроса к репозиторию.
     */
    public function toSearchCriteria(OrderSearchForm $form): OrderSearchCriteria
    {
        $values = $this->normalize($form);

        $status = $values['statusSlug'] !== null ? OrderStatus::fromSlug($values['statusSlug']) : null;
        $mode = $values['modeSlug'] !== null ? OrderMode::fromSlug($values['modeSlug']) : null;

        return new OrderSearchCriteria(
            $status !== null ? $status->getId() : null,
            $values['serviceId'],
            $mode !== null ? $mode->getId() : null,
            $values['searchValue'] === null
                ? null
                : SearchQuery::create($values['searchField'], $values['searchValue'])
        );
    }

    /**
     * Приводит значения формы к единому виду.
     *
     * @return array{
     *     statusSlug: string|null,
     *     serviceId: int|null,
     *     modeSlug: string|null,
     *     searchField: string,
     *     searchValue: string|null
     * }
     */
    private function normalize(OrderSearchForm $form): array
    {
        $status = $form->status;
        $statusSlug = $status === null || $status === '' || $status === 'all' ? null : $status;

        $serviceId = $form->service === null || $form->service === '' ? null : (int)$form->service;

        $mode = $form->mode;
        $modeSlug = $mode === null || $mode === '' ? null : $mode;

        $searchValue = $form->searchValue === null || $form->searchValue === ''
            ? null
            : (string)$form->searchValue;

        return [
            'statusSlug' => $statusSlug,
            'serviceId' => $serviceId,
            'modeSlug' => $modeSlug,
            'searchField' => $form->searchField,
            'searchValue' => $searchValue,
        ];
    }
}
