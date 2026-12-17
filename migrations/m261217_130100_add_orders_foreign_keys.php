<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция добавления внешних ключей заказов на пользователей и сервисы.
 */
class m261217_130100_add_orders_foreign_keys extends BaseMigration
{
    public function up(): void
    {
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
    }
}
