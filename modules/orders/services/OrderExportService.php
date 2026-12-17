<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\presenters\OrderListItemPresenter;
use Yii;

/**
 * Сервис подготовки заказов к выгрузке в CSV.
 */
final class OrderExportService implements OrderExportServiceInterface
{
    /**
     * @var OrderServiceInterface
     */
    private $orderService;

    /**
     * @var OrderListItemPresenter
     */
    private $orderListItemPresenter;

    /**
     * @param OrderServiceInterface $orderService
     * @param OrderListItemPresenter $orderListItemPresenter
     */
    public function __construct(
        OrderServiceInterface $orderService,
        OrderListItemPresenter $orderListItemPresenter
    ) {
        $this->orderService = $orderService;
        $this->orderListItemPresenter = $orderListItemPresenter;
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
    public function getHeaders(): array
    {
        return [
            Yii::t('orders', 'ID'),
            Yii::t('orders', 'User'),
            Yii::t('orders', 'Link'),
            Yii::t('orders', 'Quantity'),
            Yii::t('orders', 'Service'),
            Yii::t('orders', 'Status'),
            Yii::t('orders', 'Mode'),
            Yii::t('orders', 'Created'),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRows(OrderSearchCriteria $criteria): iterable
    {
        $serviceCounters = $this->orderService->getServiceCounters();

        return $this->iterateRows($criteria, $serviceCounters);
    }

    /**
     * @param OrderSearchCriteria $criteria
     * @param ServiceCounterCollection $serviceCounters
     *
     * @return iterable
     */
    private function iterateRows(
        OrderSearchCriteria $criteria,
        ServiceCounterCollection $serviceCounters
    ): iterable {
        foreach ($this->orderService->getOrdersForExport($criteria) as $order) {
            $item = $this->orderListItemPresenter->present($order, $serviceCounters);

            yield [
                $item->getId(),
                $item->getUserName(),
                $item->getLink(),
                $item->getQuantity(),
                $item->getServiceName(),
                $item->getStatusLabel(),
                $item->getModeLabel(),
                $item->getCreatedDate() . ' ' . $item->getCreatedTime(),
            ];
        }
    }
}
