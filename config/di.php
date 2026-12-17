<?php
declare(strict_types=1);

use app\db\TransactionManager;
use app\interfaces\TransactionManagerInterface;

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
];
