<?php
declare(strict_types=1);

$ordersPerPage = (int) env('ORDERS_PER_PAGE', 100);
if ($ordersPerPage < 1) {
    $ordersPerPage = 100;
}

return [
    'adminEmail' => env('ADMIN_EMAIL', 'admin@example.com'),
    'ordersPerPage' => $ordersPerPage,
];
