<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция добавления покрывающих композитных индексов для фильтров,
 * сортировки по id и подсчёта счётчиков по сервисам и режимам.
 *
 * Индексы подобраны под комбинации фильтров:
 * - status + service_id (+ mode) для выборки;
 * - status + mode (+ service_id) для выборки;
 * - service_id + mode для выборки без статуса;
 * - status + service_id + mode для агрегации счётчиков по сервисам и режимам
 *   одним запросом (без временной сортировки).
 *
 * В индексах выборки id стоит после колонок равенства, чтобы ORDER BY id DESC
 * мог читаться из индекса без filesort.
 */
class m261217_140000_add_orders_filter_indexes extends BaseMigration
{
    public function up(): void
    {
        $this->createIndex(
            'idx_orders_status_service_id_mode',
            '{{%orders}}',
            ['status', 'service_id', 'id', 'mode']
        );
        $this->createIndex(
            'idx_orders_status_mode_id_service',
            '{{%orders}}',
            ['status', 'mode', 'id', 'service_id']
        );
        $this->createIndex(
            'idx_orders_service_mode_id',
            '{{%orders}}',
            ['service_id', 'mode', 'id']
        );
        $this->createIndex(
            'idx_orders_status_service_mode',
            '{{%orders}}',
            ['status', 'service_id', 'mode']
        );
    }

    public function down(): void
    {
        $this->dropIndex('idx_orders_status_service_mode', '{{%orders}}');
        $this->dropIndex('idx_orders_service_mode_id', '{{%orders}}');
        $this->dropIndex('idx_orders_status_mode_id_service', '{{%orders}}');
        $this->dropIndex('idx_orders_status_service_id_mode', '{{%orders}}');
    }
}
