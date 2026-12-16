<?php
declare(strict_types=1);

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
     * Допустимые поля поиска.
     */
    const ALLOWED_SEARCH_FIELDS = [
        'id',
        'link',
        'username',
    ];

    /**
     * Поле поиска по умолчанию.
     */
    const DEFAULT_SEARCH_FIELD = 'id';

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
    public $searchField = self::DEFAULT_SEARCH_FIELD;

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
                'range' => self::ALLOWED_SEARCH_FIELDS,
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
                    return $model->searchField === self::DEFAULT_SEARCH_FIELD;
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
     */
    public function toSearchRequest(): OrderSearchRequestDto
    {
        $status = $this->normalizeString($this->status);
        if ($status === 'all') {
            $status = null;
        }
        $statusId = $status === null ? null : OrderStatus::idMap()[$status];

        $service = $this->normalizeString($this->service);
        $serviceId = $service === null ? null : (int)$service;

        $mode = $this->normalizeString($this->mode);
        $modeId = $mode === null ? null : OrderMode::idMap()[$mode];

        $searchField = $this->normalizeString($this->searchField);
        $searchValue = $this->normalizeString($this->searchValue);
        if ($searchValue !== null) {
            $searchField = $searchField ?? self::DEFAULT_SEARCH_FIELD;
            if ($searchField === self::DEFAULT_SEARCH_FIELD) {
                $searchValue = (string)(int)$searchValue;
            }
        } else {
            $searchField = null;
        }

        return new OrderSearchRequestDto($statusId, $serviceId, $modeId, $searchField, $searchValue);
    }

    /**
     * Приводит пустую строку и null к null.
     */
    private function normalizeString(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (string)$value;
    }
}
