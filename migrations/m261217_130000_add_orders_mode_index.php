<?php
declare(strict_types=1);

use app\migrations\BaseMigration;

/**
 * Миграция добавления индекса на режим заказа.
 *
 * Индекс (mode, id) позволяет фильтровать по режиму и сортировать
 * выборку по id без полного сканирования таблицы.
 */
class m261217_130000_add_orders_mode_index extends BaseMigration
{
    public function up(): void
    {
        $this->createIndex('idx_orders_mode_id', '{{%orders}}', ['mode', 'id']);
    }

    public function down(): void
    {
        $this->dropIndex('idx_orders_mode_id', '{{%orders}}');
    }
}
