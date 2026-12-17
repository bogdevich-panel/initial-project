<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderListRow;
use app\modules\orders\dto\OrderSearchCriteria;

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
}
