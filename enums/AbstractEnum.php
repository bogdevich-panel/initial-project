<?php
declare(strict_types=1);

namespace app\enums;

use app\interfaces\LabelableInterface;

/**
 * Реализация Enum, абстрактный класс
 *
 * Так как в 7.2 нет системных Enum, пришлось имплементировать свою вариацию.
 * Поддерживает как числовые, так и строковые идентификаторы элементов.
 */
abstract class AbstractEnum implements LabelableInterface
{
    /**
     * Ключ slug в определении элемента.
     */
    protected const KEY_SLUG = 'slug';

    /**
     * Ключ ключа перевода в определении элемента.
     */
    protected const KEY_LABEL = 'label';

    /**
     * @var array<string, EnumItem[]>
     */
    private static $cache = [];

    /**
     * Определения элементов справочника.
     *
     * @return array<int|string, array{slug: string, label: string}>
     */
    abstract protected static function definitions(): array;

    /**
     * Возвращает все элементы справочника, индексированные по id.
     *
     * @return EnumItem[]
     */
    public static function all(): array
    {
        $class = static::class;
        if (!isset(self::$cache[$class])) {
            $items = [];
            foreach (static::definitions() as $id => $definition) {
                $items[$id] = new EnumItem(
                    $id,
                    $definition[self::KEY_SLUG],
                    $definition[self::KEY_LABEL]
                );
            }
            self::$cache[$class] = $items;
        }

        return self::$cache[$class];
    }

    /**
     * Допустимые значения.
     *
     * @return (int|string)[]
     */
    public static function values(): array
    {
        return array_keys(static::all());
    }

    /**
     * Допустимые slug.
     *
     * @return string[]
     */
    public static function slugs(): array
    {
        $slugs = [];
        foreach (static::all() as $item) {
            $slugs[] = $item->getSlug();
        }

        return $slugs;
    }

    /**
     * Возвращает элемент по id.
     *
     * @param int|string $id
     *
     * @return EnumItem|null
     */
    public static function fromId($id): ?EnumItem
    {
        $items = static::all();

        return $items[$id] ?? null;
    }

    /**
     * Возвращает элемент по slug.
     *
     * @param string $slug
     *
     * @return EnumItem|null
     */
    public static function fromSlug(string $slug): ?EnumItem
    {
        foreach (static::all() as $item) {
            if ($item->getSlug() === $slug) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Возвращает slug по id.
     *
     * @param int|string $id
     *
     * @return string|null
     */
    public static function toSlug($id): ?string
    {
        $item = static::fromId($id);

        return $item !== null ? $item->getSlug() : null;
    }

    /**
     * {@inheritdoc}
     *
     * Возвращает карту id => ключ перевода.
     */
    public static function getLabels(): array
    {
        $labels = [];
        foreach (static::all() as $id => $item) {
            $labels[$id] = $item->getLabelKey();
        }

        return $labels;
    }
}
