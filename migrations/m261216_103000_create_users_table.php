<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция создания таблицы пользователей
 */
class m261216_103000_create_users_table extends BaseMigration
{
    public function up(): void
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string(300)->notNull(),
            'last_name' => $this->string(300)->notNull(),
        ], $this->tableOptions() . ' AUTO_INCREMENT=101');
    }

    public function down(): void
    {
        $this->dropTable('{{%users}}');
    }
}
