<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция добавления индексов для запросов списка заказов.
 */
class m261217_120000_add_orders_query_indexes extends BaseMigration
{
    public function up(): void
    {
        $this->createIndex('idx_orders_status_id', '{{%orders}}', ['status', 'id']);
        $this->createIndex('idx_orders_service_id_id', '{{%orders}}', ['service_id', 'id']);
        $this->dropIndex('idx_orders_service_id', '{{%orders}}');
        $this->createIndex('idx_orders_user_id_id', '{{%orders}}', ['user_id', 'id']);
    }

    public function down(): void
    {
        $this->createIndex('idx_orders_service_id', '{{%orders}}', 'service_id');
        $this->dropIndex('idx_orders_user_id_id', '{{%orders}}');
        $this->dropIndex('idx_orders_service_id_id', '{{%orders}}');
        $this->dropIndex('idx_orders_status_id', '{{%orders}}');
    }
}
