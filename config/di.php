<?php
declare(strict_types=1);

use app\db\TransactionManager;
use app\interfaces\CsvExportServiceInterface;
use app\interfaces\TransactionManagerInterface;
use app\services\CsvExportService;

/**
 * Общие определения зависимостей приложения для DI-контейнера.
 *
 * Модули регистрируют свои зависимости самостоятельно в bootstrap().
 */
return [
    TransactionManagerInterface::class => TransactionManager::class,
    TransactionManager::class => function (): TransactionManager {
        return new TransactionManager(Yii::$app->db);
    },
    CsvExportServiceInterface::class => CsvExportService::class,
    CsvExportService::class => function (): CsvExportService {
        return new CsvExportService();
    },
];
