<?php
declare(strict_types=1);

namespace app\modules\orders\forms;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\SearchQuery;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\enums\OrderStatus;
use yii\base\Model;

/**
 * Форма поиска и фильтрации заказов.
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
                'range' => array_merge(array_keys(OrderStatus::idMap()), ['all']),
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
                'range' => array_keys(OrderMode::idMap()),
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

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'status' => 'Статус',
            'service' => 'Сервис',
            'mode' => 'Режим',
            'searchField' => 'Поле поиска',
            'searchValue' => 'Значение поиска',
        ];
    }

    /**
     * Строит состояние поиска для шаблонов из прошедших валидацию атрибутов.
     */
    public function toSearchState(): OrderSearchState
    {
        $status = $this->status === '' || $this->status === 'all' ? null : $this->status;
        $serviceId = $this->service === null || $this->service === ''
            ? null
            : (int)$this->service;
        $mode = $this->mode === '' ? null : $this->mode;
        $searchValue = $this->searchValue === null || $this->searchValue === ''
            ? null
            : (string)$this->searchValue;

        return new OrderSearchState(
            $status,
            $serviceId,
            $mode,
            $this->searchField,
            $searchValue
        );
    }

    /**
     * Строит критерии запроса к репозиторию из прошедших валидацию атрибутов.
     */
    public function toSearchCriteria(): OrderSearchCriteria
    {
        $status = $this->status === '' || $this->status === 'all'
            ? null
            : (OrderStatus::idMap()[$this->status] ?? null);
        $serviceId = $this->service === null || $this->service === ''
            ? null
            : (int)$this->service;
        $mode = $this->mode === ''
            ? null
            : (OrderMode::idMap()[$this->mode] ?? null);
        $searchValue = $this->searchValue === null || $this->searchValue === ''
            ? null
            : (string)$this->searchValue;

        return new OrderSearchCriteria(
            $status,
            $serviceId,
            $mode,
            $searchValue === null ? null : new SearchQuery($this->searchField, $searchValue)
        );
    }
}
