<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\services\OrderServiceInterface;
use yii\base\Module;
use yii\web\Controller;
use yii\web\UnprocessableEntityHttpException;

/**
 * Контроллер для работы со списком заказов
 */
class ListController extends Controller
{
    /**
     * Количество заказов на странице.
     */
    private const ORDERS_LIMIT = 100;

    /**
     * @var OrderServiceInterface
     */
    private $orderService;

    /**
     * @param string $id
     * @param Module $module
     * @param OrderServiceInterface $orderService
     * @param array $config
     */
    public function __construct(string $id, Module $module, OrderServiceInterface $orderService, array $config = [])
    {
        $this->orderService = $orderService;
        parent::__construct($id, $module, $config);
    }

    /**
     * Отдает список заказов
     *
     * @param string|null $status статус заказов из URL (/orders/:status)
     * @param array $filter параметры фильтрации: filter[service], filter[mode]
     * @param array $search параметры поиска: search[field], search[value]
     *
     * @return string
     *
     * @throws UnprocessableEntityHttpException
     */
    public function actionIndex(?string $status = null, array $filter = [], array $search = []): string
    {
        $serviceCounters = $this->orderService->getOrderByServiceCounters();

        $searchForm = new OrderSearchForm();
        $searchForm->load([
            'status' => $status,
            'service' => $filter['service'] ?? null,
            'mode' => $filter['mode'] ?? null,
            'searchField' => $search['field'] ?? OrderSearchForm::DEFAULT_SEARCH_FIELD,
            'searchValue' => $search['value'] ?? null,
        ], '');

        if (!$searchForm->validate()) {
            throw new UnprocessableEntityHttpException(implode(' ', $searchForm->getFirstErrors()));
        }

        $searchRequest = $searchForm->toSearchRequest();

        $orders = $this->orderService->getOrders($searchRequest, self::ORDERS_LIMIT);

        return $this->render('index', [
            'orders' => $orders,
            'serviceCounters' => $serviceCounters,
            'totalOrdersByServiceCount' => $serviceCounters->getTotal(),
            'totalOrdersCount' => $this->orderService->getOrdersTotalCounter($searchRequest),
            'status' => $status,
            'filter' => $filter,
            'search' => $search,
        ]);
    }
}
