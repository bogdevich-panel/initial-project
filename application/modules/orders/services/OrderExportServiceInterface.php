<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;

/**
 * Интерфейс сервиса подготовки данных заказов к выгрузке.
 */
interface OrderExportServiceInterface
{
    /**
     * Возвращает имя файла выгрузки.
     */
    public function getFileName(): string;

    /**
     * Возвращает все заказы, подходящие под критерии, в виде итератора.
     *
     * @return iterable|OrderListRow[]
     */
    public function getOrdersForExport(OrderSearchCriteria $criteria): iterable;

    /**
     * Возвращает счётчики заказов по сервисам с учётом фильтров и поиска.
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection;
}
