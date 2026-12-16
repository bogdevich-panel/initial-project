<?php

namespace app\modules\orders\controllers;

use app\modules\orders\services\OrderServiceInterface;
use yii\web\Controller;

/**
 * Контроллер для работы со списком заказов
 */
class ListController extends Controller
{
    /**
     * @var OrderServiceInterface
     */
    private $orderService;

    /**
     * @param string $id
     * @param \yii\base\Module $module
     * @param OrderServiceInterface $orderService
     * @param array $config
     */
    public function __construct($id, $module, OrderServiceInterface $orderService, $config = [])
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
     * @return string
     */
    public function actionIndex($status = null, $filter = [], $search = []): string
    {
        $serviceCounters = $this->orderService->getOrderByServiceCounters();
        $orders = $this->orderService->getOrders();

        return $this->render('index', [
            'orders' => $orders,
            'serviceCounters' => $serviceCounters,
            'totalOrdersByServiceCount' => $serviceCounters->getTotal(),
            'totalOrdersCount' => $this->orderService->getOrdersTotalCounter(),
        ]);
    }
}
