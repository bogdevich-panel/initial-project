<?php
declare(strict_types=1);

namespace app\commands;

/**
 * Расширение стандартного контроллера миграций.
 *
 * Позволяет применить все новые миграции, кроме указанных:
 *
 * ```
 * yii migrate --exclude='*add_orders_foreign_keys'
 * yii migrate --exclude='m261217_130100_add_orders_foreign_keys,m261217_140000_another'
 * ```
 *
 * Исключённые миграции остаются неприменёнными, и их можно накатить
 * позже обычной командой `yii migrate`.
 */
class MigrateController extends \yii\console\controllers\MigrateController
{
    /**
     * @var array список миграций, которые нужно пропустить.
     * Поддерживаются точные имена классов и glob-шаблоны (fnmatch).
     */
    public $exclude = [];

    /**
     * {@inheritdoc}
     */
    public function options($actionID)
    {
        return array_merge(parent::options($actionID), ['exclude']);
    }

    /**
     * {@inheritdoc}
     */
    protected function getNewMigrations()
    {
        $migrations = parent::getNewMigrations();
        if (empty($this->exclude)) {
            return $migrations;
        }

        $patterns = array_values(array_filter(array_map('trim', $this->exclude)));
        if (empty($patterns)) {
            return $migrations;
        }

        return array_values(array_filter($migrations, static function (string $migration) use ($patterns): bool {
            $shortName = $migration;
            if (($pos = strrpos($migration, '\\')) !== false) {
                $shortName = substr($migration, $pos + 1);
            }

            foreach ($patterns as $pattern) {
                if (
                    $migration === $pattern
                    || $shortName === $pattern
                    || fnmatch($pattern, $migration)
                    || fnmatch($pattern, $shortName)
                ) {
                    return false;
                }
            }

            return true;
        }));
    }
}
