<?php
declare(strict_types=1);

namespace app\migrations;

use yii\db\Migration;

/**
 * Base class for application migrations.
 * Provides common table options matching the source schema dump
 * (InnoDB, utf8mb4_general_ci, ROW_FORMAT=COMPACT).
 */
abstract class BaseMigration extends Migration
{
    /**
     * @return string options appended to CREATE TABLE statements
     */
    protected function tableOptions(): string
    {
        return 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=COMPACT';
    }
}
