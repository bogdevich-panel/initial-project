<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\ModeCounterCollection;
use app\modules\orders\dto\ModeCounterDto;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\dto\ServiceCounterDto;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\interfaces\ServiceCounterRepositoryInterface;
use yii\db\Connection;
use yii\db\Query;

/**
 * Репозиторий счётчиков заказов по сервисам и режимам.
 */
class ServiceCounterRepository implements ServiceCounterRepositoryInterface
{
    /**
     * @var Connection
     */
    private $db;

    /**
     * @var OrderQueryBuilder
     */
    private $queryBuilder;

    /**
     * @param Connection $db
     * @param OrderQueryBuilder|null $queryBuilder
     */
    public function __construct(Connection $db, ?OrderQueryBuilder $queryBuilder = null)
    {
        $this->db = $db;
        $this->queryBuilder = $queryBuilder !== null ? $queryBuilder : new OrderQueryBuilder();
    }

    /**
     * {@inheritdoc}
     */
    public function getServiceCounters(OrderSearchCriteria $criteria): ServiceCounterCollection
    {
        // тут мы маппим описание сервисов и их каунтеры относительно количества заказов
        // можно было бы одним запросом посчитать, но два отдельных маленьких запроса быстрее
        // первый кандидат на кэширование, если по ТЗ у нас есть возможность отдавать данные с какой-то задержкой
        // (на текущей задаче и текущем объеме внедрять кэш не стал)
        $services = (new Query())
            ->select(['id', 'name'])
            ->from('{{%services}}')
            ->indexBy('id')
            ->all($this->db);

        // сам фильтр по сервису не учитываем, чтобы можно было переключаться между сервисами
        $counters = $this->queryBuilder
            ->build($criteria->withoutService())
            ->select(['count' => 'COUNT(*)'])
            ->groupBy('service_id')
            ->indexBy('service_id')
            ->column($this->db);

        $serviceCounters = [];
        foreach ($services as $id => $service) {
            $serviceCounters[] = new ServiceCounterDto(
                (int)$service['id'],
                (string)$service['name'],
                (int)($counters[$id] ?? 0)
            );
        }

        usort($serviceCounters, static function (ServiceCounterDto $a, ServiceCounterDto $b): int {
            return $b->getCount() <=> $a->getCount() ?: $a->getId() <=> $b->getId();
        });

        return new ServiceCounterCollection($serviceCounters);
    }

    /**
     * {@inheritdoc}
     */
    public function getModeCounters(OrderSearchCriteria $criteria): ModeCounterCollection
    {
        // сам фильтр по режиму не учитываем, чтобы можно было переключаться между режимами
        $counters = $this->queryBuilder
            ->build($criteria->withoutMode())
            ->select(['count' => 'COUNT(*)'])
            ->groupBy('mode')
            ->indexBy('mode')
            ->column($this->db);

        $modeCounters = [];
        foreach (OrderMode::values() as $modeId) {
            $modeCounters[] = new ModeCounterDto(
                (int)$modeId,
                (int)($counters[$modeId] ?? 0)
            );
        }

        return new ModeCounterCollection($modeCounters);
    }
}
