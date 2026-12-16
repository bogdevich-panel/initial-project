<?php

use app\migrations\BaseMigration;

/**
 * Миграция создания таблицы сервисов
 */
class m261216_103000_create_services_table extends BaseMigration
{
    public function up()
    {
        $this->createTable('{{%services}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(300)->notNull(),
        ], $this->tableOptions() . ' AUTO_INCREMENT=18');
    }

    public function down()
    {
        $this->dropTable('{{%services}}');
    }
}
