<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\ModeCounterCollection;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;

/**
 * Интерфейс репозитория счётчиков заказов по сервисам.
 */
interface ServiceCounterRepositoryInterface
{
    /**
     * Возвращает все сервисы с количеством заказов по каждому с учётом фильтров и поиска.
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection;

    /**
     * Возвращает количество заказов по каждому режиму с учётом фильтров и поиска.
     */
    public function getModeCounters(OrderSearchCriteria $criteria): ModeCounterCollection;
}
