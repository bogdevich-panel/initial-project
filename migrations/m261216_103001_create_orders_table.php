<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция создания таблицы заказов с индексами и внешними ключами.
 */
class m261216_103001_create_orders_table extends BaseMigration
{
    public function up(): void
    {
        $this->createTable('{{%orders}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'link' => $this->string(300)->notNull()->append('COLLATE utf8mb4_estonian_ci'),
            'quantity' => $this->integer()->notNull(),
            'service_id' => $this->integer()->notNull(),
            'status' => $this->tinyInteger(1)->notNull()->comment('0 - Pending, 1 - In progress, 2 - Completed, 3 - Canceled, 4 - Fail'),
            'created_at' => $this->integer()->notNull(),
            'mode' => $this->tinyInteger(1)->notNull()->comment('0 - Manual, 1 - Auto'),
        ], $this->tableOptions() . ' AUTO_INCREMENT=100001');

        $this->createIndex('idx_orders_status_id', '{{%orders}}', ['status', 'id']);
        $this->createIndex('idx_orders_service_id_id', '{{%orders}}', ['service_id', 'id']);
        $this->createIndex('idx_orders_user_id_id', '{{%orders}}', ['user_id', 'id']);
        $this->createIndex('idx_orders_mode_id', '{{%orders}}', ['mode', 'id']);

        $this->addForeignKey(
            'fk_orders_user_id',
            '{{%orders}}',
            'user_id',
            '{{%users}}',
            'id',
            'RESTRICT',
            'RESTRICT'
        );
        $this->addForeignKey(
            'fk_orders_service_id',
            '{{%orders}}',
            'service_id',
            '{{%services}}',
            'id',
            'RESTRICT',
            'RESTRICT'
        );
    }

    public function down(): void
    {
        $this->dropForeignKey('fk_orders_service_id', '{{%orders}}');
        $this->dropForeignKey('fk_orders_user_id', '{{%orders}}');
        $this->dropTable('{{%orders}}');
    }
}
