<?php
declare(strict_types=1);

/**
 * English (en) translations for the "orders" message category.
 */
return [
    'column.id' => 'ID',
    'column.user' => 'User',
    'column.link' => 'Link',
    'column.quantity' => 'Quantity',
    'column.service' => 'Service',
    'column.status' => 'Status',
    'column.mode' => 'Mode',
    'column.created' => 'Created',
    'filter.all_count' => 'All ({count})',
    'status.all' => 'All orders',
    'status.pending' => 'Pending',
    'status.in_progress' => 'In progress',
    'status.completed' => 'Completed',
    'status.canceled' => 'Canceled',
    'status.fail' => 'Fail',
    'mode.manual' => 'Manual',
    'mode.auto' => 'Auto',
    'search.placeholder' => 'Search orders',
    'search_field.id' => 'Order ID',
    'search_field.link' => 'Link',
    'search_field.username' => 'Username',
    'attribute.status' => 'Status',
    'attribute.service' => 'Service',
    'attribute.mode' => 'Mode',
    'attribute.search_field' => 'Search field',
    'attribute.search_value' => 'Search value',
    // Date/time formats for Yii::$app->formatter (PHP date() syntax)
    'format.date' => 'm/d/Y',
    'format.time' => 'H:i:s',
    // Exceptions and validation errors
    'error.search.empty' => 'Search value cannot be empty.',
    'error.search.too_long' => 'Search value must not exceed {max} characters.',
    'error.search.id_invalid' => 'Order ID must be a positive integer.',
    'error.search.unknown_field' => 'Unknown search field: "{field}".',
    'error.search.no_words' => 'Search value for field "{field}" contains no words.',
    'error.unknown_query' => 'Unknown search query type: "{class}".',
    'error.batch_size' => 'Batch size must be a positive integer.',
];
