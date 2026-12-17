<?php
declare(strict_types=1);

use app\interfaces\CsvExportServiceInterface;
use app\services\CsvExportService;
use app\services\ExceptionMessageTranslator;

/**
 * Общие определения зависимостей приложения для DI-контейнера.
 *
 * Модули регистрируют свои зависимости самостоятельно в bootstrap().
 */
return [
    CsvExportServiceInterface::class => static function (): CsvExportService {
        return new CsvExportService(Yii::$app->getResponse());
    },
    ExceptionMessageTranslator::class => static function (): ExceptionMessageTranslator {
        return new ExceptionMessageTranslator(Yii::$app->get('i18n'), Yii::$app->language);
    },
];
