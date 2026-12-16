<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция создания таблицы сервисов
 */
class m261216_103000_create_services_table extends BaseMigration
{
    public function up(): void
    {
        $this->createTable('{{%services}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(300)->notNull(),
        ], $this->tableOptions() . ' AUTO_INCREMENT=18');
    }

    public function down(): void
    {
        $this->dropTable('{{%services}}');
    }
}
