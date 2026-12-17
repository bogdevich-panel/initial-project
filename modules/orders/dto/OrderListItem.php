<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * Read-модель строки списка заказов, готовая к отображению.
 */
final class OrderListItem
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var string
     */
    private $userName;

    /**
     * @var string
     */
    private $link;

    /**
     * @var int
     */
    private $quantity;

    /**
     * @var string
     */
    private $serviceName;

    /**
     * @var int
     */
    private $serviceCount;

    /**
     * @var string
     */
    private $statusLabel;

    /**
     * @var string
     */
    private $modeLabel;

    /**
     * @var string
     */
    private $createdDate;

    /**
     * @var string
     */
    private $createdTime;

    /**
     * @param int $id
     * @param string $userName
     * @param string $link
     * @param int $quantity
     * @param string $serviceName
     * @param int $serviceCount
     * @param string $statusLabel
     * @param string $modeLabel
     * @param string $createdDate
     * @param string $createdTime
     */
    public function __construct(
        int $id,
        string $userName,
        string $link,
        int $quantity,
        string $serviceName,
        int $serviceCount,
        string $statusLabel,
        string $modeLabel,
        string $createdDate,
        string $createdTime
    ) {
        $this->id = $id;
        $this->userName = $userName;
        $this->link = $link;
        $this->quantity = $quantity;
        $this->serviceName = $serviceName;
        $this->serviceCount = $serviceCount;
        $this->statusLabel = $statusLabel;
        $this->modeLabel = $modeLabel;
        $this->createdDate = $createdDate;
        $this->createdTime = $createdTime;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getUserName(): string
    {
        return $this->userName;
    }

    /**
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @return string
     */
    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    /**
     * @return int
     */
    public function getServiceCount(): int
    {
        return $this->serviceCount;
    }

    /**
     * @return string
     */
    public function getStatusLabel(): string
    {
        return $this->statusLabel;
    }

    /**
     * @return string
     */
    public function getModeLabel(): string
    {
        return $this->modeLabel;
    }

    /**
     * @return string
     */
    public function getCreatedDate(): string
    {
        return $this->createdDate;
    }

    /**
     * @return string
     */
    public function getCreatedTime(): string
    {
        return $this->createdTime;
    }
}
