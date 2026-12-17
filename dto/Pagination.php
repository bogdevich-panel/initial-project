<?php
declare(strict_types=1);

namespace app\dto;

use InvalidArgumentException;

/**
 * Состояние пагинации: вычисленные границы страниц и диапазон элементов.
 */
final class Pagination
{
    /**
     * Количество отображаемых номеров страниц.
     */
    private const DEFAULT_WINDOW_SIZE = 10;

    /**
     * @var int
     */
    private $currentPage;

    /**
     * @var int
     */
    private $perPage;

    /**
     * @var int
     */
    private $totalCount;

    /**
     * @var int
     */
    private $totalPages;

    /**
     * @var int
     */
    private $windowStart;

    /**
     * @var int
     */
    private $windowEnd;

    /**
     * @param PageRequest $pageRequest запрошенная страница
     * @param int $totalCount общее количество элементов
     * @param int $windowSize количество отображаемых номеров страниц
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        PageRequest $pageRequest,
        int $totalCount,
        int $windowSize = self::DEFAULT_WINDOW_SIZE
    ) {
        if ($totalCount < 0) {
            throw new InvalidArgumentException('Общее количество элементов не может быть отрицательным.');
        }

        if ($windowSize < 1) {
            throw new InvalidArgumentException('Размер окна страниц должен быть положительным целым числом.');
        }

        $this->perPage = $pageRequest->getPerPage();
        $this->totalCount = $totalCount;
        $this->totalPages = max(1, (int)ceil($totalCount / $this->perPage));
        $this->currentPage = min($pageRequest->getPage(), $this->totalPages);

        $windowStart = max(1, $this->currentPage - (int)floor($windowSize / 2));
        $windowEnd = min($this->totalPages, $windowStart + $windowSize - 1);
        $this->windowStart = max(1, $windowEnd - $windowSize + 1);
        $this->windowEnd = $windowEnd;
    }

    /**
     * @return int
     */
    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    /**
     * @return int
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * @return int
     */
    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    /**
     * @return int
     */
    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    /**
     * Смещение выборки для текущей страницы.
     *
     * @return int
     */
    public function getOffset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    /**
     * Номер первого элемента на странице (0, если элементов нет).
     *
     * @return int
     */
    public function getFrom(): int
    {
        return $this->totalCount === 0 ? 0 : $this->getOffset() + 1;
    }

    /**
     * Номер последнего элемента на странице.
     *
     * @return int
     */
    public function getTo(): int
    {
        return min($this->getOffset() + $this->perPage, $this->totalCount);
    }

    /**
     * Номера страниц в отображаемом окне.
     *
     * @return int[]
     */
    public function getPageNumbers(): array
    {
        return range($this->windowStart, $this->windowEnd);
    }
}
