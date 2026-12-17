<?php
declare(strict_types=1);

namespace app\modules\orders\forms;

use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\enums\OrderStatus;
use Yii;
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

        $searchValue = $search['value'] ?? null;
        $searchField = $search['field'] ?? OrderSearchField::DEFAULT_FIELD;
        if (!is_string($searchValue) || trim($searchValue) === '') {
            // Без значения поиска поле поиска не валидируем: пустой поиск не должен давать 422.
            $searchField = OrderSearchField::DEFAULT_FIELD;
        }

        $form = new self();
        $form->setAttributes([
            'status' => $queryParams['status'] ?? null,
            'service' => $queryParams['service'] ?? null,
            'mode' => $queryParams['mode'] ?? null,
            'searchField' => $searchField,
            'searchValue' => $searchValue,
        ], false);

        return $form;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'status' => Yii::t('orders', 'attribute.status'),
            'service' => Yii::t('orders', 'attribute.service'),
            'mode' => Yii::t('orders', 'attribute.mode'),
            'searchField' => Yii::t('orders', 'attribute.search_field'),
            'searchValue' => Yii::t('orders', 'attribute.search_value'),
        ];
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
                'range' => OrderSearchField::values(),
                'skipOnEmpty' => false,
            ],
            [
                ['searchValue'],
                'string',
                'strict' => false,
                'skipOnEmpty' => true,
            ],
        ];
    }
}
