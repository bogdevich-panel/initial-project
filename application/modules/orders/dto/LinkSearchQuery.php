<?php
declare(strict_types=1);

namespace app\modules\orders\dto;

use app\modules\orders\enums\OrderSearchField;

/**
 * Поисковый запрос по ссылке заказа.
 */
final class LinkSearchQuery extends SearchQuery
{
    /**
     * @var string
     */
    private $link;

    /**
     * @param string $value значение поиска
     *
     * @throws \app\modules\orders\exceptions\InvalidSearchQueryException
     */
    public function __construct(string $value)
    {
        $this->link = self::normalizeStringValue($value);
    }

    /**
     * {@inheritdoc}
     */
    public function getField(): string
    {
        return OrderSearchField::LINK;
    }

    /**
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }
}
