<?php
declare(strict_types=1);

/**
 * Russian (ru) translations for the "orders" message category.
 */
return [
    'column.id' => 'ID',
    'column.user' => 'Пользователь',
    'column.link' => 'Ссылка',
    'column.quantity' => 'Количество',
    'column.service' => 'Сервис',
    'column.status' => 'Статус',
    'column.mode' => 'Режим',
    'column.created' => 'Создан',
    'filter.all_count' => 'Все ({count})',
    'status.all' => 'Все заказы',
    'status.pending' => 'Ожидает',
    'status.in_progress' => 'В работе',
    'status.completed' => 'Завершён',
    'status.canceled' => 'Отменён',
    'status.fail' => 'Ошибка',
    'mode.manual' => 'Вручную',
    'mode.auto' => 'Авто',
    'search.placeholder' => 'Поиск заказов',
    'search_field.id' => 'ID заказа',
    'search_field.link' => 'Ссылка',
    'search_field.username' => 'Имя пользователя',
    'attribute.status' => 'Статус',
    'attribute.service' => 'Сервис',
    'attribute.mode' => 'Режим',
    'attribute.search_field' => 'Поле поиска',
    'attribute.search_value' => 'Значение поиска',
    // Date/time formats for Yii::$app->formatter (PHP date() syntax)
    'format.date' => 'd.m.Y',
    'format.time' => 'H:i:s',
    // Exceptions and validation errors
    'error.search.empty' => 'Значение поиска не может быть пустым.',
    'error.search.too_long' => 'Значение поиска не должно превышать {max} символов.',
    'error.search.id_invalid' => 'Идентификатор заказа должен быть положительным целым числом.',
    'error.search.unknown_field' => 'Неизвестное поле поиска: "{field}".',
    'error.search.no_words' => 'Значение поиска по полю "{field}" не содержит слов.',
    'error.unknown_query' => 'Неизвестный тип поискового запроса: "{class}".',
    'error.batch_size' => 'Размер пакета должен быть положительным числом.',
];
