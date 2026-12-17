<?php
declare(strict_types=1);

namespace app\enums;

/**
 * Элемент enum-справочника: значение, slug и ключ перевода.
 */
final class EnumItem
{
    /**
     * @var int|string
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
     * @param int|string $id
     * @param string $slug
     * @param string $labelKey
     */
    public function __construct($id, string $slug, string $labelKey)
    {
        $this->id = $id;
        $this->slug = $slug;
        $this->labelKey = $labelKey;
    }

    /**
     * @return int|string
     */
    public function getId()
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
