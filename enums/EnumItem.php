<?php
declare(strict_types=1);

namespace app\enums;

/**
 * Элемент enum-справочника: числовое значение, slug и ключ перевода.
 */
final class EnumItem
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var string
     */
    private $slug;

    /**
     * @var string
     */
    private $labelKey;

    /**
     * @param int $id
     * @param string $slug
     * @param string $labelKey
     */
    public function __construct(int $id, string $slug, string $labelKey)
    {
        $this->id = $id;
        $this->slug = $slug;
        $this->labelKey = $labelKey;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @return string
     */
    public function getLabelKey(): string
    {
        return $this->labelKey;
    }
}
