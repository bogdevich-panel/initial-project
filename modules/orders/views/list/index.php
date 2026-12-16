<?php

/** @var yii\web\View $this */
/** @var array $orders */

use yii\helpers\Html;

$this->title = 'Заказы';
?>
<h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>№</th>
            <th>Клиент</th>
            <th>Статус</th>
            <th class="text-right">Сумма</th>
            <th>Создан</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= (int) $order['id'] ?></td>
            <td><?= Html::encode($order['customer']) ?></td>
            <td><?= Html::encode($order['status']) ?></td>
            <td class="text-right"><?= number_format($order['total'], 2, ',', ' ') ?> ₽</td>
            <td><?= Html::encode($order['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
