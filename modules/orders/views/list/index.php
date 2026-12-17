<?php declare(strict_types=1);

use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\dto\ServiceCounterCollection;
use app\modules\orders\models\Order;

/** @var yii\web\View $this */
/** @var Order[] $orders */
/** @var ServiceCounterCollection $serviceCountersCollection */
/** @var int $totalOrdersCount */
/** @var int $currentPage */
/** @var int $perPage */
/** @var OrderSearchState $searchState */

$this->title = Yii::t('app', 'Orders');

$route = '/orders/list/index';

?>

<?= $this->render('_statusTabs', [
    'route' => $route,
    'searchState' => $searchState,
]) ?>

<?= $this->render('_ordersTable', [
    'orders' => $orders,
    'serviceCountersCollection' => $serviceCountersCollection,
    'searchState' => $searchState,
    'route' => $route,
]) ?>

<?= $this->render('@app/views/components/_pagination', [
    'route' => $route,
    'routeParams' => $searchState,
    'currentPage' => $currentPage,
    'totalCount' => $totalOrdersCount,
    'perPage' => $perPage,
]) ?>
