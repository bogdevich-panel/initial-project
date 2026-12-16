<?php

namespace app\modules\orders\repositories;

use app\modules\orders\dto\ServiceCounterDto;
use yii\db\Query;

/**
 * Репозиторий заказов.
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * {@inheritdoc}
     */
    public function getServiceCounters(): array
    {
        $services = (new Query())
            ->select(['id', 'name'])
            ->from('{{%services}}')
            ->indexBy('id')
            ->all();

        $counters = (new Query())
            ->select(['count' => 'COUNT(*)'])
            ->from('{{%orders}}')
            ->groupBy('service_id')
            ->indexBy('service_id')
            ->column();

        $serviceCounters = [];
        foreach ($services as $id => $service) {
            $serviceCounters[$id] = new ServiceCounterDto(
                (int)$service['id'],
                (string)$service['name'],
                (int)($counters[$id] ?? 0)
            );
        }

        return $serviceCounters;
    }
}
