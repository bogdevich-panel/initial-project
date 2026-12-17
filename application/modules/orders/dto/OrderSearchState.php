<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\interfaces\RouteParamsInterface;
use app\modules\orders\enums\OrderSearchField;

/**
 * Состояние поиска и фильтрации списка заказов.
 *
 * Хранит значения в том виде, в котором они пришли из URL (slug'и статуса и режима),
 * и используется шаблонами для подсветки активных фильтров и построения ссылок.
 */
final class OrderSearchState implements RouteParamsInterface
{
    /**
     * @var string|null
     */
    private $status;

    /**
     * @var int|null
     */
    private $serviceId;

    /**
     * @var string|null
     */
    private $mode;

    /**
     * @var string
     */
    private $searchField;

    /**
     * @var string|null
     */
    private $searchValue;

    /**
     * @param string|null $status slug статуса
     * @param int|null $serviceId идентификатор сервиса
     * @param string|null $mode slug режима
     * @param string $searchField поле поиска
     * @param string|null $searchValue значение поиска
     */
    public function __construct(
        ?string $status = null,
        ?int $serviceId = null,
        ?string $mode = null,
        string $searchField = OrderSearchField::DEFAULT_FIELD,
        ?string $searchValue = null
    ) {
        $this->status = $status;
        $this->serviceId = $serviceId;
        $this->mode = $mode;
        $this->searchField = $searchField;
        $this->searchValue = $searchValue;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @return int|null
     */
    public function getServiceId(): ?int
    {
        return $this->serviceId;
    }

    /**
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode;
    }

    /**
     * @return string
     */
    public function getSearchField(): string
    {
        return $this->searchField;
    }

    /**
     * @return string|null
     */
    public function getSearchValue(): ?string
    {
        return $this->searchValue;
    }

    /**
     * Возвращает состояние с другим статусом.
     *
     * Смена статуса сбрасывает фильтры сервиса и режима.
     */
    public function withStatus(?string $status): self
    {
        return new self($status, null, null, $this->searchField, $this->searchValue);
    }

    /**
     * Возвращает состояние с другим сервисом.
     */
    public function withService(?int $serviceId): self
    {
        return new self($this->status, $serviceId, $this->mode, $this->searchField, $this->searchValue);
    }

    /**
     * Возвращает состояние с другим режимом.
     */
    public function withMode(?string $mode): self
    {
        return new self($this->status, $this->serviceId, $mode, $this->searchField, $this->searchValue);
    }

    /**
     * Возвращает состояние с другими параметрами поиска.
     *
     * Новый поиск сбрасывает фильтры сервиса и режима.
     */
    public function withSearch(?string $searchField, ?string $searchValue): self
    {
        return new self(
            $this->status,
            null,
            null,
            $searchField ?? OrderSearchField::DEFAULT_FIELD,
            $searchValue
        );
    }

    /**
     * Возвращает параметры состояния для маршрута.
     *
     * @return array<string, mixed>
     */
    public function toRouteParams(): array
    {
        $params = [
            'status' => $this->status,
            'service' => $this->serviceId,
            'mode' => $this->mode,
        ];

        if ($this->searchValue !== null) {
            $params['search'] = [
                'field' => $this->searchField,
                'value' => $this->searchValue,
            ];
        }

        return $params;
    }
}
