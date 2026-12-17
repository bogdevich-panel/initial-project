<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * Критерии поиска и фильтрации заказов для запроса к репозиторию.
 */
final class OrderSearchCriteria
{
    /**
     * @var int|null
     */
    private $status;

    /**
     * @var int|null
     */
    private $serviceId;

    /**
     * @var int|null
     */
    private $mode;

    /**
     * @var SearchQuery|null
     */
    private $searchQuery;

    /**
     * @param int|null $status
     * @param int|null $serviceId
     * @param int|null $mode
     * @param SearchQuery|null $searchQuery
     */
    public function __construct(
        ?int $status = null,
        ?int $serviceId = null,
        ?int $mode = null,
        ?SearchQuery $searchQuery = null
    ) {
        $this->status = $status;
        $this->serviceId = $serviceId;
        $this->mode = $mode;
        $this->searchQuery = $searchQuery;
    }

    /**
     * @return int|null
     */
    public function getStatus(): ?int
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
     * @return int|null
     */
    public function getMode(): ?int
    {
        return $this->mode;
    }

    /**
     * @return SearchQuery|null
     */
    public function getSearchQuery(): ?SearchQuery
    {
        return $this->searchQuery;
    }

    /**
     * Возвращает критерии без фильтра по сервису.
     */
    public function withoutService(): self
    {
        return new self($this->status, null, $this->mode, $this->searchQuery);
    }

    /**
     * Возвращает критерии без фильтра по режиму.
     */
    public function withoutMode(): self
    {
        return new self($this->status, $this->serviceId, null, $this->searchQuery);
    }
}
