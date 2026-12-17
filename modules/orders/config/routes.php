<?php
declare(strict_types=1);

return [
    'orders/export' => 'orders/list/export',
    'orders/<status:[\w\-]+>' => 'orders/list/index',
    'orders' => 'orders/list/index',
];
