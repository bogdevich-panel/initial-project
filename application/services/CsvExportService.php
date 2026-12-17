<?php
declare(strict_types=1);

namespace app\services;

use app\interfaces\CsvExportServiceInterface;
use InvalidArgumentException;
use RuntimeException;
use yii\web\Response;

/**
 * Сервис потоковой выгрузки данных в CSV.
 *
 * Формирует строки по одной и пишет их напрямую в выходной поток,
 * поэтому объём выгрузки не ограничен доступной памятью PHP.
 */
final class CsvExportService implements CsvExportServiceInterface
{
    /**
     * @var Response
     */
    private $response;

    /**
     * @param Response $response
     */
    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    /**
     * {@inheritdoc}
     */
    public function createResponse(string $fileName, array $headers, iterable $rows): Response
    {
        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->setDownloadHeaders($fileName, 'text/csv; charset=UTF-8');

        $response->stream = static function () use ($headers, $rows): iterable {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                throw new RuntimeException('Не удалось открыть выходной поток для формирования CSV.');
            }

            try {
                fputcsv($handle, $headers, ',', '"');

                foreach ($rows as $row) {
                    if (!is_array($row)) {
                        throw new InvalidArgumentException('Строка CSV должна быть массивом значений.');
                    }

                    fputcsv($handle, $row, ',', '"');
                    fflush($handle);
                }
            } finally {
                fclose($handle);
            }

            return [];
        };

        return $response;
    }
}
