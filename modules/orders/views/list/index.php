<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\collections\ServiceCounterCollection;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\models\Order;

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
$searchField = isset($search['field'])
    ? (string)$search['field']
    : OrderSearchForm::DEFAULT_SEARCH_FIELD;
$searchFormAction = UrlHelper::buildUrl($route, $currentParams, ['filter' => null, 'search' => null]);
$currentPage = max(1, (int)Yii::$app->request->get('page', 1));
$activeStatus = ($status === null || $status === '' || $status === 'all') ? null : $status;
$formatter = Yii::$app->formatter;
$dateFormat = 'php:' . Yii::t('orders', 'Y-m-d');
$timeFormat = 'php:' . Yii::t('orders', 'H:i:s');
?>

<?= $this->render('_statusTabs', [
    'route' => $route,
    'currentParams' => $currentParams,
    'activeStatus' => $activeStatus,
    'searchFormAction' => $searchFormAction,
    'searchValue' => $searchValue,
    'searchField' => $searchField,
    'filter' => $filter,
]) ?>

<?= $this->render('_ordersTable', [
    'orders' => $orders,
    'serviceCounters' => $serviceCounters,
    'totalOrdersByServiceCount' => $totalOrdersByServiceCount,
    'filter' => $filter,
    'route' => $route,
    'currentParams' => $currentParams,
    'formatter' => $formatter,
    'dateFormat' => $dateFormat,
    'timeFormat' => $timeFormat,
]) ?>

<?= $this->render('_pagination', [
    'route' => $route,
    'currentParams' => $currentParams,
    'currentPage' => $currentPage,
    'totalOrdersCount' => $totalOrdersCount,
]) ?>
