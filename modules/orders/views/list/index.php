<?php declare(strict_types=1);

use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchState;

/** @var yii\web\View $this */
/** @var OrdersListResult $ordersList */
/** @var OrderSearchState $searchState */

$this->title = Yii::t('app', 'Orders');

$route = '/orders/list/index';

?>

<?= $this->render('_statusTabs', [
    'route' => $route,
    'searchState' => $searchState,
]) ?>

<?= $this->render('_ordersTable', [
    'orders' => $ordersList->getOrders(),
    'serviceCountersCollection' => $ordersList->getServiceCounters(),
    'searchState' => $searchState,
    'route' => $route,
]) ?>

<?= $this->render('@app/views/components/_pagination', [
    'route' => $route,
    'routeParams' => $searchState,
    'pagination' => $ordersList->getPagination(),
]) ?>
