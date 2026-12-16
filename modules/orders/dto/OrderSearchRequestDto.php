<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * DTO поискового запроса заказов.
 */
class OrderSearchRequestDto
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
     * @var string|null
     */
    private $searchField;

    /**
     * @var string|null
     */
    private $searchValue;

    /**
     * @param int|null $status
     * @param int|null $serviceId
     * @param int|null $mode
     * @param string|null $searchField
     * @param string|null $searchValue
     */
    public function __construct(
        ?int $status = null,
        ?int $serviceId = null,
        ?int $mode = null,
        ?string $searchField = null,
        ?string $searchValue = null
    ) {
        $this->status = $status;
        $this->serviceId = $serviceId;
        $this->mode = $mode;
        $this->searchField = $searchField;
        $this->searchValue = $searchValue;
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
     * @return string|null
     */
    public function getSearchField(): ?string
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
}
