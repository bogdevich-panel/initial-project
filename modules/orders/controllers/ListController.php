<?php

namespace app\modules\orders\controllers;

use app\modules\orders\models\Order;
use yii\web\Controller;

/**
 * Default controller of the orders module.
 */
class ListController extends Controller
{
    /**
     * Lists orders.
     *
     * @return string
     */
    public function actionIndex()
    {
        $orders = Order::find()
            ->with(['user', 'service'])
            ->limit(10)
            ->all();

        return $this->render('index', [
            'orders' => $orders,
        ]);
    }
}
