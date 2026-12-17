<?php
declare(strict_types=1);

namespace app\modules\orders\services;

use app\modules\orders\dto\OrderSearchCriteria;

/**
 * Интерфейс сервиса подготовки заказов к выгрузке.
 */
interface OrderExportServiceInterface
{
    /**
     * Возвращает имя файла выгрузки.
     */
    public function getFileName(): string;

    /**
     * Возвращает заголовки CSV-файла.
     *
     * @return array<int, string>
     */
    public function getHeaders(): array;

    /**
     * Возвращает строки CSV-файла для заказов по критериям.
     *
     * @return iterable
     */
    public function getRows(OrderSearchCriteria $criteria): iterable;
}
