<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

/**
 * Строка выборки заказов для списка (read-модель без привязки к ActiveRecord).
 */
final class OrderListRow
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var int
     */
    private $serviceId;

    /**
     * @var string
     */
    private $firstName;

    /**
     * @var string
     */
    private $lastName;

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
    private $status;

    /**
     * @var int
     */
    private $mode;

    /**
     * @var int
     */
    private $createdAt;

    /**
     * @param int $id
     * @param int $serviceId
     * @param string $firstName
     * @param string $lastName
     * @param string $link
     * @param int $quantity
     * @param string $serviceName
     * @param int $status
     * @param int $mode
     * @param int $createdAt
     */
    public function __construct(
        int    $id,
        int    $serviceId,
        string $firstName,
        string $lastName,
        string $link,
        int    $quantity,
        string $serviceName,
        int    $status,
        int    $mode,
        int    $createdAt
    ) {
        $this->id = $id;
        $this->serviceId = $serviceId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->link = $link;
        $this->quantity = $quantity;
        $this->serviceName = $serviceName;
        $this->status = $status;
        $this->mode = $mode;
        $this->createdAt = $createdAt;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return int
     */
    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    /**
     * @return string
     */
    public function getFirstName(): string
    {
        return trim($this->firstName);
    }

    /**
     * @return string
     */
    public function getLastName(): string
    {
        return trim($this->lastName);
    }

    /**
     * @return string
     */
    public function getFullName(): string
    {
        $fullName = sprintf('%s %s', $this->getFirstName(), $this->getLastName());

        return trim($fullName);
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
    public function getStatus(): int
    {
        return $this->status;
    }

    /**
     * @return int
     */
    public function getMode(): int
    {
        return $this->mode;
    }

    /**
     * @return int
     */
    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }
}
