<?php

namespace app\modules\orders\forms;

use app\modules\orders\dto\OrderSearchRequestDto;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use yii\base\Model;

/**
 * Форма поиска и фильтрации заказов.
 */
class OrderSearchForm extends Model
{
    /**
     * Соответствие полей поиска из запроса полям базы данных.
     */
    const SEARCH_FIELD_MAP = [
        'id' => 'id',
        'link' => 'link',
        'username' => 'username',
    ];

    /**
     * @var string|null
     */
    public $status;

    /**
     * @var int|string|null
     */
    public $service;

    /**
     * @var int|string|null
     */
    public $mode;

    /**
     * @var string|null
     */
    public $searchField = 'id';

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
                'range' => array_map('strval', array_merge(
                    array_keys(OrderMode::getLabels()),
                    array_keys(OrderMode::idMap())
                )),
                'skipOnEmpty' => true,
            ],
            [
                ['searchField'],
                'in',
                'range' => array_keys(self::SEARCH_FIELD_MAP),
            ],
            [
                ['searchValue'],
                'filter',
                'filter' => function ($value) {
                    return is_scalar($value) ? trim((string)$value) : $value;
                },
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
                    return $model->searchField === 'id';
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
     * Строит DTO поискового запроса из прошедших валидацию атрибутов.
     *
     * @return OrderSearchRequestDto
     */
    public function toSearchRequest(): OrderSearchRequestDto
    {
        $status = null;
        if ($this->status !== null && $this->status !== '' && $this->status !== 'all') {
            $status = OrderStatus::idMap()[$this->status];
        }

        $serviceId = ($this->service !== null && $this->service !== '')
            ? (int)$this->service
            : null;

        $mode = null;
        if ($this->mode !== null && $this->mode !== '') {
            $mode = OrderMode::idMap()[(string)$this->mode] ?? (int)$this->mode;
        }

        $searchField = null;
        $searchValue = null;
        if ($this->searchValue !== null && $this->searchValue !== '') {
            $searchField = self::SEARCH_FIELD_MAP[$this->searchField];
            $searchValue = $searchField === 'id'
                ? (string)(int)$this->searchValue
                : $this->searchValue;
        }

        return new OrderSearchRequestDto($status, $serviceId, $mode, $searchField, $searchValue);
    }
}
