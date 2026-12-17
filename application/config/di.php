<?php
declare(strict_types=1);

use app\interfaces\CsvExportServiceInterface;
use app\services\CsvExportService;

/**
 * Общие определения зависимостей приложения для DI-контейнера.
 *
 * Модули регистрируют свои зависимости самостоятельно в bootstrap().
 */
return [
    CsvExportServiceInterface::class => static function (): CsvExportService {
        return new CsvExportService(Yii::$app->getResponse());
    },
];
