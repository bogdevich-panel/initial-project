<?php declare(strict_types=1);

use app\modules\orders\dto\OrderListItem;
use app\modules\orders\dto\OrdersListResult;
use app\modules\orders\dto\OrderSearchState;

/** @var yii\web\View $this */
/** @var OrdersListResult $ordersList */
/** @var OrderListItem[] $orderItems */
/** @var OrderSearchState $searchState */
/** @var string $route */
/** @var string $exportRoute */

$this->title = Yii::t('app', 'nav.orders');

?>

<?= $this->render('_statusTabs', [
    'route' => $route,
    'searchState' => $searchState,
]) ?>

<?= $this->render('_ordersTable', [
    'orders' => $orderItems,
    'serviceCountersCollection' => $ordersList->getServiceCounters(),
    'modeCountersCollection' => $ordersList->getModeCounters(),
    'searchState' => $searchState,
    'route' => $route,
]) ?>

<?= $this->render('@app/views/components/_pagination', [
    'route' => $route,
    'routeParams' => $searchState,
    'pagination' => $ordersList->getPagination(),
]) ?>

<?= $this->render('@app/modules/orders/views/components/_saveResult', [
    'route' => $exportRoute,
    'searchState' => $searchState,
]) ?>
