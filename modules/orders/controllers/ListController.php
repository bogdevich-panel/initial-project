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
     * @return string
     */
    public function actionIndex(): string
    {
        $serviceCounters = $this->orderService->getServiceCounters();
        $totalCount = $serviceCounters->getTotal();
        $orders = $this->orderService->getOrders();

        return $this->render('index', [
            'serviceCounters' => $serviceCounters,
            'totalCount' => $totalCount,
            'orders' => $orders,
        ]);
    }
}
