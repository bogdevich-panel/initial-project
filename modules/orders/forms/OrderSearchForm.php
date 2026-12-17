<?php
declare(strict_types=1);

namespace app\modules\orders\forms;

use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\enums\OrderStatus;
use yii\base\Model;

/**
 * Входная форма поиска и фильтрации заказов.
 *
 * Отвечает только за разбор и валидацию query-параметров.
 * Сборка доменных DTO вынесена в OrderSearchAssembler.
 */
class OrderSearchForm extends Model
{
    /**
     * @var string|null
     */
    public $status;

    /**
     * @var string|null
     */
    public $service;

    /**
     * @var string|null
     */
    public $mode;

    /**
     * @var string
     */
    public $searchField = OrderSearchField::DEFAULT_FIELD;

    /**
     * @var string|null
     */
    public $searchValue;

    /**
     * Создаёт форму из query-параметров запроса.
     *
     * Разбор входных данных (в том числе вложенных search[field] / search[value])
     * выполняется здесь, а не в контроллере.
     *
     * @param array<string, mixed> $queryParams
     *
     * @return self
     */
    public static function fromQueryParams(array $queryParams): self
    {
        $search = $queryParams['search'] ?? [];
        if (!is_array($search)) {
            $search = [];
        }

        $form = new self();
        $form->load([
            'status' => $queryParams['status'] ?? null,
            'service' => $queryParams['service'] ?? null,
            'mode' => $queryParams['mode'] ?? null,
            'searchField' => $search['field'] ?? OrderSearchField::DEFAULT_FIELD,
            'searchValue' => $search['value'] ?? null,
        ], '');

        return $form;
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [
                ['status', 'service', 'mode', 'searchField'],
                'string',
                'strict' => false,
            ],
            [
                ['status'],
                'in',
                'range' => array_merge(OrderStatus::slugs(), ['all']),
                'skipOnEmpty' => true,
            ],
            [
                ['service'],
                'integer',
                'min' => 1,
                'skipOnEmpty' => true,
            ],
            [
                ['mode'],
                'in',
                'range' => OrderMode::slugs(),
                'skipOnEmpty' => true,
            ],
            [
                ['searchField'],
                'in',
                'range' => OrderSearchField::getValues(),
                'skipOnEmpty' => false,
            ],
            [
                ['searchValue'],
                'trim',
            ],
            [
                ['searchValue'],
                'string',
                'max' => 300,
                'skipOnEmpty' => true,
                'strict' => false,
                'when' => function (self $model): bool {
                    return $model->searchField !== OrderSearchField::ID;
                },
            ],
            [
                ['searchValue'],
                'integer',
                'min' => 1,
                'when' => function (self $model): bool {
                    return $model->searchField === OrderSearchField::ID;
                },
                'skipOnEmpty' => true,
            ],
        ];
    }
}
