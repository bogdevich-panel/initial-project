<?php
declare(strict_types=1);

namespace app\dto;

use InvalidArgumentException;

/**
 * Запрос страницы: номер страницы и количество элементов на странице.
 */
final class PageRequest
{
    /**
     * @var int
     */
    private $page;

    /**
     * @var int
     */
    private $perPage;

    /**
     * @param int $page номер страницы (начиная с 1)
     * @param int $perPage количество элементов на странице
     *
     * @throws InvalidArgumentException
     */
    public function __construct(int $page, int $perPage)
    {
        if ($page < 1) {
            throw new InvalidArgumentException('Номер страницы должен быть положительным целым числом.');
        }

        if ($perPage < 1) {
            throw new InvalidArgumentException(
                'Количество элементов на странице должно быть положительным целым числом.'
            );
        }

        $this->page = $page;
        $this->perPage = $perPage;
    }

    /**
     * Создаёт запрос страницы из query-параметров.
     *
     * Отсутствующий или некорректный параметр page трактуется как первая страница.
     *
     * @param array<string, mixed> $queryParams
     * @param int $perPage
     *
     * @return self
     */
    public static function fromQueryParams(array $queryParams, int $perPage): self
    {
        $rawPage = $queryParams['page'] ?? 1;
        $page = is_scalar($rawPage) ? (int)$rawPage : 0;

        return new self($page > 0 ? $page : 1, $perPage);
    }

    /**
     * @return int
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * @return int
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }
}
