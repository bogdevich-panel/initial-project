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
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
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
        return new OrderSearchState(
            $this->getNormalizedStatus(),
            $this->getNormalizedServiceId(),
            $this->getNormalizedMode(),
            $this->searchField,
            $this->getNormalizedSearchValue()
        );
    }

    /**
     * Строит критерии запроса к репозиторию из прошедших валидацию атрибутов.
     */
    public function toSearchCriteria(): OrderSearchCriteria
    {
        $status = $this->getNormalizedStatus();
        $mode = $this->getNormalizedMode();
        $searchValue = $this->getNormalizedSearchValue();

        return new OrderSearchCriteria(
            $status === null ? null : OrderStatus::idMap()[$status],
            $this->getNormalizedServiceId(),
            $mode === null ? null : OrderMode::idMap()[$mode],
            $searchValue === null ? null : new SearchQuery($this->searchField, $searchValue)
        );
    }

    /**
     * @return string|null
     */
    private function getNormalizedStatus(): ?string
    {
        $status = $this->status ?: null;

        return $status === 'all' ? null : $status;
    }

    /**
     * @return int|null
     */
    private function getNormalizedServiceId(): ?int
    {
        return empty($this->service) ? null : (int)$this->service;
    }

    /**
     * @return string|null
     */
    private function getNormalizedMode(): ?string
    {
        return empty($this->mode) ? null : $this->mode;
    }

    /**
     * @return string|null
     */
    private function getNormalizedSearchValue(): ?string
    {
        return $this->searchValue === null || $this->searchValue === '' ? null : $this->searchValue;
    }
}
