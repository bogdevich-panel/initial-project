<?php
declare(strict_types=1);

namespace app\interfaces;

use yii\web\Response;

/**
 * Интерфейс сервиса экспорта данных в CSV.
 */
interface CsvExportServiceInterface
{
    /**
     * Формирует потоковый CSV-ответ для скачивания.
     *
     * @param string $fileName имя скачиваемого файла
     * @param array<int, string> $headers заголовки колонок
     * @param iterable $rows итератор строк, каждая строка — массив значений
     *
     * @return Response
     */
    public function createResponse(string $fileName, array $headers, iterable $rows): Response;
}
