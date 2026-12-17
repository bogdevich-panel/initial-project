<?php
declare(strict_types=1);

namespace app\services;

use app\interfaces\CsvExportServiceInterface;
use InvalidArgumentException;
use RuntimeException;
use Yii;
use yii\web\Response;

/**
 * Сервис потоковой выгрузки данных в CSV.
 *
 * Формирует строки по одной и отдаёт их через потоковый ответ,
 * поэтому объём выгрузки не ограничен доступной памятью PHP.
 */
final class CsvExportService implements CsvExportServiceInterface
{
    /**
     * {@inheritdoc}
     */
    public function createResponse(string $fileName, array $headers, iterable $rows): Response
    {
        $response = Yii::$app->getResponse();
        $response->format = Response::FORMAT_RAW;
        $response->setDownloadHeaders($fileName, 'text/csv; charset=UTF-8');

        $response->stream = function () use ($headers, $rows): iterable {
            $handle = fopen('php://temp', 'r+');
            if ($handle === false) {
                throw new RuntimeException('Не удалось открыть временный поток для формирования CSV.');
            }

            try {
                yield $this->createCsvLine($handle, $headers);

                foreach ($rows as $row) {
                    if (!is_array($row)) {
                        throw new InvalidArgumentException('Строка CSV должна быть массивом значений.');
                    }

                    yield $this->createCsvLine($handle, $row);
                }
            } finally {
                fclose($handle);
            }
        };

        return $response;
    }

    /**
     * Формирует одну CSV-строку средствами fputcsv.
     *
     * @param resource $handle
     * @param array<int, mixed> $fields
     */
    private function createCsvLine($handle, array $fields): string
    {
        ftruncate($handle, 0);
        rewind($handle);
        fputcsv($handle, $fields, ',', '"');
        rewind($handle);

        return (string)stream_get_contents($handle);
    }
}
