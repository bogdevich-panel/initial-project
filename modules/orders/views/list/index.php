<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use app\modules\orders\models\Order;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Order[] $orders */

/** @var ServiceCounterCollection $serviceCounters */
/** @var int $totalOrdersByServiceCount */
/** @var int $totalOrdersCount */
/** @var string|null $status */
/** @var array $filter */
/** @var array $search */

$this->title = Yii::t('app', 'Orders');

$route = '/orders/list/index';
$currentParams = [
    'status' => $status,
    'filter' => $filter,
    'search' => $search,
];

$searchValue = isset($search['value']) ? (string)$search['value'] : '';
$searchField = isset($search['field']) ? (string)$search['field'] : 'id';
$searchFormAction = UrlHelper::buildUrl($route, $currentParams, ['filter' => null, 'search' => null]);
$currentPage = max(1, (int)Yii::$app->request->get('page', 1));
$activeStatus = ($status === null || $status === '' || $status === 'all') ? null : $status;
$statusTabs = [
    [Yii::t('orders', 'All orders'), null],
    [Yii::t('orders', 'Pending'), OrderStatus::PENDING_SLUG],
    [Yii::t('orders', 'In progress'), OrderStatus::IN_PROGRESS_SLUG],
    [Yii::t('orders', 'Completed'), OrderStatus::COMPLETED_SLUG],
    [Yii::t('orders', 'Canceled'), OrderStatus::CANCELED_SLUG],
    [Yii::t('orders', 'Error'), OrderStatus::FAIL_SLUG],
];
?>

<ul class="nav nav-tabs p-b">
    <?php foreach ($statusTabs as [$label, $tabStatus]): ?>
        <li<?= $activeStatus === $tabStatus ? ' class="active"' : '' ?>>
            <?= Html::a(
                    $label,
                    UrlHelper::buildUrl($route, $currentParams, ['status' => $tabStatus])
            ) ?>
        </li>
    <?php endforeach; ?>
    <li class="pull-right custom-search">
        <form class="form-inline" action="<?= Html::encode($searchFormAction) ?>" method="get">
            <?php foreach ($filter as $filterName => $filterValue): ?>
                <?php if (!is_array($filterValue)): ?>
                    <input type="hidden" name="filter[<?= Html::encode($filterName) ?>]"
                           value="<?= Html::encode($filterValue) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <div class="input-group">
                <input type="text" name="search[value]" class="form-control" value="<?= Html::encode($searchValue) ?>"
                       placeholder="<?= Yii::t('orders', 'Search orders') ?>">
                <span class="input-group-btn search-select-wrap">

            <select class="form-control search-select" name="search[field]">
              <option value="id"<?= $searchField === 'id' ? ' selected' : '' ?>><?= Yii::t('orders', 'Order ID') ?></option>
              <option value="link"<?= $searchField === 'link' ? ' selected' : '' ?>><?= Yii::t('orders', 'Link') ?></option>
              <option value="username"<?= $searchField === 'username' ? ' selected' : '' ?>><?= Yii::t('orders', 'Username') ?></option>
            </select>
            <button type="submit" class="btn btn-default"><span class="glyphicon glyphicon-search"
                                                                aria-hidden="true"></span></button>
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
                <button class="btn btn-th btn-default dropdown-toggle" type="button" id="dropdownMenu1"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <?= Yii::t('orders', 'Service') ?>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                    <?php $filterWithoutService = $filter; unset($filterWithoutService['service']); ?>
                    <li><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $filterWithoutService])) ?>"><?= Yii::t('orders', 'All ({count})', ['count' => $totalOrdersByServiceCount]) ?></a></li>
                    <?php foreach ($serviceCounters as $serviceCounter): ?>
                        <?php $serviceFilter = $filter; $serviceFilter['service'] = $serviceCounter->getId(); ?>
                        <li>
                            <a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $serviceFilter])) ?>">
                                <span class="label-id"><?= $serviceCounter->getCount() ?></span>
                                <?= Html::encode(Yii::t('orders', $serviceCounter->getName())) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </th>
        <th><?= Yii::t('orders', 'Status') ?></th>
        <th class="dropdown-th">
            <div class="dropdown">
                <button class="btn btn-th btn-default dropdown-toggle" type="button" id="dropdownMenu1"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <?= Yii::t('orders', 'Mode') ?>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                    <?php $filterWithoutMode = $filter; unset($filterWithoutMode['mode']); ?>
                    <?php $manualFilter = $filter; $manualFilter['mode'] = OrderMode::MANUAL; ?>
                    <?php $autoFilter = $filter; $autoFilter['mode'] = OrderMode::AUTO; ?>
                    <li class="active"><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $filterWithoutMode])) ?>"><?= Yii::t('orders', 'All') ?></a></li>
                    <li><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $manualFilter])) ?>"><?= Yii::t('orders', 'Manual') ?></a></li>
                    <li><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['filter' => $autoFilter])) ?>"><?= Yii::t('orders', 'Auto') ?></a></li>
                </ul>
            </div>
        </th>
        <th><?= Yii::t('orders', 'Created') ?></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <?php
            $createdAt = (int)$order->created_at;
            $formatter = Yii::$app->formatter;
            $dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
            $timeFormat = 'php:' . Yii::t('orders', 'H:i:s');
        ?>
        <tr>
            <td>
                <?= (int)$order->id ?>
            </td>
            <td>
                <?= $order->user !== null ? Html::encode($order->user->getFullName()) : '' ?>
            </td>
            <td class="link">
                <?= Html::encode($order->link) ?>
            </td>
            <td>
                <?= (int)$order->quantity ?>
            </td>
            <td class="service">
                <span class="label-id">
                    <?php $serviceCounter = $serviceCounters->getByServiceId((int)$order->service_id); ?>
                    <?= $serviceCounter !== null ? $serviceCounter->getCount() : 0 ?>
                </span>
                <?= $order->service !== null ? Html::encode(Yii::t('orders', $order->service->name)) : '' ?>
            </td>
            <td>
                <?= $order->getStatusLabel() !== null ? Html::encode(Yii::t('orders', $order->getStatusLabel())) : '' ?>
            </td>
            <td>
                <?= $order->getModeLabel() !== null ? Html::encode(Yii::t('orders', $order->getModeLabel())) : '' ?>
            </td>
            <td>
                <span class="nowrap"><?= Html::encode($formatter->asDate($createdAt, $dateFormat)) ?></span>
                <span class="nowrap"><?= Html::encode($formatter->asTime($createdAt, $timeFormat)) ?></span>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="row">
    <div class="col-sm-8">

        <nav>
            <ul class="pagination">
                <li class="disabled"><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['page' => max(1, $currentPage - 1)])) ?>" aria-label="<?= Yii::t('orders', 'Previous') ?>">&laquo;</a></li>
                <?php for ($page = 1; $page <= 10; $page++): ?>
                    <li<?= $page === $currentPage ? ' class="active"' : '' ?>><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['page' => $page])) ?>"><?= $page ?></a></li>
                <?php endfor; ?>
                <li><a href="<?= Html::encode(UrlHelper::buildUrl($route, $currentParams, ['page' => $currentPage + 1])) ?>" aria-label="<?= Yii::t('orders', 'Next') ?>">&raquo;</a></li>
            </ul>
        </nav>

    </div>
    <div class="col-sm-4 pagination-counters">
        <?= Yii::t('orders', '{from} to {to} of {total}', [
                'from' => 1,
                'to' => 100,
                'total' => $totalOrdersCount,
        ]) ?>
    </div>

</div>
