<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция создания таблицы заказов
 */
class m261216_103000_create_orders_table extends BaseMigration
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
    }

    public function down(): void
    {
        $this->dropTable('{{%orders}}');
    }
}
