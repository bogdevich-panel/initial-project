<?php

namespace app\modules\orders\controllers;

use app\modules\orders\models\Order;
use app\modules\orders\repositories\OrderRepositoryInterface;
use yii\web\Controller;

/**
 * Default controller of the orders module.
 */
class ListController extends Controller
{
    /**
     * @var OrderRepositoryInterface
     */
    private $orderRepository;

    /**
     * @param string $id
     * @param \yii\base\Module $module
     * @param OrderRepositoryInterface $orderRepository
     * @param array $config
     */
    public function __construct($id, $module, OrderRepositoryInterface $orderRepository, $config = [])
    {
        $this->orderRepository = $orderRepository;
        parent::__construct($id, $module, $config);
    }

    /**
     * Lists orders.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $serviceCounters = $this->orderRepository->getServiceCounters();
        $totalCount = array_sum(array_column($serviceCounters, 'count'));

        $orders = Order::find()
            ->with(['user', 'service'])
            ->limit(10)
            ->all();

        return $this->render('index', [
            'serviceCounters' => $serviceCounters,
            'totalCount' => $totalCount,
            'orders' => $orders,
        ]);
    }
}
