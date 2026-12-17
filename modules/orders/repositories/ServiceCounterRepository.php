<?php
declare(strict_types=1);

namespace app\modules\orders\repositories;

use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\dto\ServiceCounterDto;
use yii\db\Connection;
use yii\db\Query;

/**
 * Репозиторий счётчиков заказов по сервисам.
 */
class ServiceCounterRepository implements ServiceCounterRepositoryInterface
{
    /**
     * @var Connection
     */
    private $db;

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
    public function getServiceCounters(): ServiceCounterCollection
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

        $counters = (new Query())
            ->select(['count' => 'COUNT(*)'])
            ->from('{{%orders}}')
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

        return new ServiceCounterCollection($serviceCounters);
    }
}
