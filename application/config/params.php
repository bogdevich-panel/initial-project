<?php
declare(strict_types=1);

$ordersPerPage = (int) env('ORDERS_PER_PAGE', 100);
if ($ordersPerPage < 1) {
    $ordersPerPage = 100;
}

$ordersExportBatchSize = (int) env('ORDERS_EXPORT_BATCH_SIZE', 1000);
if ($ordersExportBatchSize < 1) {
    $ordersExportBatchSize = 1000;
}

return [
    'adminEmail' => env('ADMIN_EMAIL', 'admin@example.com'),
    'ordersPerPage' => $ordersPerPage,
    'ordersExportBatchSize' => $ordersExportBatchSize,
];
