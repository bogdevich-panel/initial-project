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
    use BuildsOrderQueryTrait;

    /**
     * @var Connection
     */
    private $db;

    /**
     * @var array<int, array<int, int>>|null совместные счётчики service_id => mode_id => count
     */
    private $jointCounters;

    /**
     * @var OrderSearchCriteria|null критерии, для которых посчитаны jointCounters
     */
    private $jointCountersCriteria;

    /**
     * @param Connection $db
     */
    public function __construct(Connection $db)
    {
        $this->db = $db;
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

        // сам фильтр по сервису не учитываем, чтобы можно было переключаться между сервисами;
        // фильтр по режиму при этом учитываем вручную из совместных счётчиков
        $modeFilter = $criteria->getMode();
        $countsByService = [];
        foreach ($this->getJointCounters($criteria) as $serviceId => $modeCounts) {
            $countsByService[$serviceId] = $modeFilter !== null
                ? ($modeCounts[$modeFilter] ?? 0)
                : array_sum($modeCounts);
        }

        $serviceCounters = [];
        foreach ($services as $id => $service) {
            $serviceCounters[] = new ServiceCounterDto(
                (int)$service['id'],
                (string)$service['name'],
                (int)($countsByService[(int)$id] ?? 0)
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
        $countsByMode = [];
        foreach (OrderMode::values() as $modeId) {
            $countsByMode[(int)$modeId] = 0;
        }

        // сам фильтр по режиму не учитываем, чтобы можно было переключаться между режимами;
        // фильтр по сервису при этом учитываем вручную из совместных счётчиков
        $serviceFilter = $criteria->getServiceId();
        foreach ($this->getJointCounters($criteria) as $serviceId => $modeCounts) {
            if ($serviceFilter !== null && $serviceId !== $serviceFilter) {
                continue;
            }

            foreach ($modeCounts as $modeId => $count) {
                if (isset($countsByMode[$modeId])) {
                    $countsByMode[$modeId] += $count;
                }
            }
        }

        $modeCounters = [];
        foreach ($countsByMode as $modeId => $count) {
            $modeCounters[] = new ModeCounterDto($modeId, $count);
        }

        return new ModeCounterCollection($modeCounters);
    }

    /**
     * Возвращает совместные счётчики по сервисам и режимам без учёта фильтров
     * по сервису и режиму (остальные фильтры и поиск учитываются).
     *
     * @return array<int, array<int, int>> service_id => mode_id => count
     */
    private function getJointCounters(OrderSearchCriteria $criteria): array
    {
        if ($this->jointCounters !== null && $this->jointCountersCriteria === $criteria) {
            return $this->jointCounters;
        }

        $rows = $this->buildOrderQuery($criteria->withoutServiceAndMode())
            ->select(['service_id', 'mode', 'count' => 'COUNT(*)'])
            ->groupBy(['service_id', 'mode'])
            ->all($this->db);

        $jointCounters = [];
        foreach ($rows as $row) {
            $serviceId = (int)$row['service_id'];
            $modeId = (int)$row['mode'];
            if (!isset($jointCounters[$serviceId])) {
                $jointCounters[$serviceId] = [];
            }
            $jointCounters[$serviceId][$modeId] = (int)$row['count'];
        }

        $this->jointCounters = $jointCounters;
        $this->jointCountersCriteria = $criteria;

        return $jointCounters;
    }
}
