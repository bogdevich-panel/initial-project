<?php

/** @var yii\web\View $this */
/** @var \app\modules\orders\models\Order[] $orders */

use yii\helpers\Html;

$this->title = Yii::t('app', 'Orders');
?>

<ul class="nav nav-tabs p-b">
    <li class="active"><a href="#"><?= Yii::t('orders', 'All orders') ?></a></li>
    <li><a href="#"><?= Yii::t('orders', 'Pending') ?></a></li>
    <li><a href="#"><?= Yii::t('orders', 'In progress') ?></a></li>
    <li><a href="#"><?= Yii::t('orders', 'Completed') ?></a></li>
    <li><a href="#"><?= Yii::t('orders', 'Canceled') ?></a></li>
    <li><a href="#"><?= Yii::t('orders', 'Error') ?></a></li>
    <li class="pull-right custom-search">
        <form class="form-inline" action="/admin/orders" method="get">
            <div class="input-group">
                <input type="text" name="search" class="form-control" value="" placeholder="<?= Yii::t('orders', 'Search orders') ?>">
                <span class="input-group-btn search-select-wrap">

            <select class="form-control search-select" name="search-type">
              <option value="1" selected=""><?= Yii::t('orders', 'Order ID') ?></option>
              <option value="2"><?= Yii::t('orders', 'Link') ?></option>
              <option value="3"><?= Yii::t('orders', 'Username') ?></option>
            </select>
            <button type="submit" class="btn btn-default"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></button>
            </span>
            </div>
        </form>
    </li>
</ul>
<table class="table order-table">
    <thead>
    <tr>
        <th><?= Yii::t('orders', 'ID') ?></th>
        <th><?= Yii::t('orders', 'User') ?></th>
        <th><?= Yii::t('orders', 'Link') ?></th>
        <th><?= Yii::t('orders', 'Quantity') ?></th>
        <th class="dropdown-th">
            <div class="dropdown">
                <button class="btn btn-th btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <?= Yii::t('orders', 'Service') ?>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                    <li class="active"><a href=""><?= Yii::t('orders', 'All ({count})', ['count' => 894931]) ?></a></li>
                    <li><a href=""><span class="label-id">214</span> <?= Yii::t('orders', 'Real Views') ?></a></li>
                    <li><a href=""><span class="label-id">215</span> <?= Yii::t('orders', 'Page Likes') ?></a></li>
                    <li><a href=""><span class="label-id">10</span> <?= Yii::t('orders', 'Page Likes') ?></a></li>
                    <li><a href=""><span class="label-id">217</span> <?= Yii::t('orders', 'Page Likes') ?></a></li>
                    <li><a href=""><span class="label-id">221</span> <?= Yii::t('orders', 'Followers') ?></a></li>
                    <li><a href=""><span class="label-id">224</span> <?= Yii::t('orders', 'Groups Join') ?></a></li>
                    <li><a href=""><span class="label-id">230</span> <?= Yii::t('orders', 'Website Likes') ?></a></li>
                </ul>
            </div>
        </th>
        <th><?= Yii::t('orders', 'Status') ?></th>
        <th class="dropdown-th">
            <div class="dropdown">
                <button class="btn btn-th btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <?= Yii::t('orders', 'Mode') ?>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                    <li class="active"><a href=""><?= Yii::t('orders', 'All') ?></a></li>
                    <li><a href=""><?= Yii::t('orders', 'Manual') ?></a></li>
                    <li><a href=""><?= Yii::t('orders', 'Auto') ?></a></li>
                </ul>
            </div>
        </th>
        <th><?= Yii::t('orders', 'Created') ?></th>
    </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <?php
            $statusLabel = $order->getStatusLabel();
            $modeLabel = $order->getModeLabel();
            $createdAt = (int) $order->created_at;
            $formatter = Yii::$app->formatter;
            $dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
            $timeFormat = 'php:' . Yii::t('orders', 'H:i:s');
            ?>
        <tr>
            <td><?= (int) $order->id ?></td>
            <td><?= $order->user !== null ? Html::encode($order->user->getFullName()) : '' ?></td>
            <td class="link"><?= Html::encode($order->link) ?></td>
            <td><?= (int) $order->quantity ?></td>
            <td class="service">
                <span class="label-id"><?= (int) $order->service_id ?></span><?= $order->service !== null ? Html::encode(Yii::t('orders', $order->service->name)) : '' ?>
            </td>
            <td><?= $statusLabel !== null ? Html::encode(Yii::t('orders', $statusLabel)) : '' ?></td>
            <td><?= $modeLabel !== null ? Html::encode(Yii::t('orders', $modeLabel)) : '' ?></td>
            <td><span class="nowrap"><?= Html::encode($formatter->asDate($createdAt, $dateFormat)) ?></span><span class="nowrap"><?= Html::encode($formatter->asTime($createdAt, $timeFormat)) ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="row">
    <div class="col-sm-8">

        <nav>
            <ul class="pagination">
                <li class="disabled"><a href="" aria-label="<?= Yii::t('orders', 'Previous') ?>">&laquo;</a></li>
                <li class="active"><a href="">1</a></li>
                <li><a href="">2</a></li>
                <li><a href="">3</a></li>
                <li><a href="">4</a></li>
                <li><a href="">5</a></li>
                <li><a href="">6</a></li>
                <li><a href="">7</a></li>
                <li><a href="">8</a></li>
                <li><a href="">9</a></li>
                <li><a href="">10</a></li>
                <li><a href="" aria-label="<?= Yii::t('orders', 'Next') ?>">&raquo;</a></li>
            </ul>
        </nav>

    </div>
    <div class="col-sm-4 pagination-counters">
        <?= Yii::t('orders', '{from} to {to} of {total}', [
            'from' => 1,
            'to' => 100,
            'total' => 3263,
        ]) ?>
    </div>

</div>
