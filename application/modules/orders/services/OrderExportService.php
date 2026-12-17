<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;

/**
 * Сервис подготовки данных заказов к выгрузке в CSV.
 */
final class OrderExportService implements OrderExportServiceInterface
{
    /**
     * @var OrderServiceInterface
     */
    private $orderService;

    /**
     * @param OrderServiceInterface $orderService
     */
    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * {@inheritdoc}
     */
    public function getFileName(): string
    {
        return 'orders_' . date('Ymd_His') . '.csv';
    }

    /**
     * {@inheritdoc}
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable
    {
        return $this->orderService->getOrdersForExport($criteria);
    }

    /**
     * {@inheritdoc}
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection
    {
        return $this->orderService->getServiceCounters($criteria);
    }
}
