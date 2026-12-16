<?php

use app\migrations\BaseMigration;

/**
 * Миграция добавления индекса service_id в таблицу заказов
 */
class m261216_160000_add_index_to_orders_service_id extends BaseMigration
{
    public function up()
    {
        $this->createIndex('idx_orders_service_id', '{{%orders}}', 'service_id');
    }

    public function down()
    {
        $this->dropIndex('idx_orders_service_id', '{{%orders}}');
    }
}
