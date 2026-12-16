<?php

namespace app\modules\orders\controllers;

use yii\web\Controller;

/**
 * Default controller of the orders module.
 */
class DefaultController extends Controller
{
    /**
     * Lists orders.
     *
     * @return string
     */
    public function actionIndex()
    {
        // Placeholder data. Replace with an ActiveRecord query once the Order model is in place.
        $orders = [
            ['id' => 1, 'customer' => 'ООО «Ромашка»', 'status' => 'new', 'total' => 12500.00, 'created_at' => '2026-12-16 10:15:00'],
            ['id' => 2, 'customer' => 'ИП Иванов', 'status' => 'processing', 'total' => 4300.00, 'created_at' => '2026-12-15 18:40:00'],
            ['id' => 3, 'customer' => 'ООО «Вектор»', 'status' => 'done', 'total' => 28900.00, 'created_at' => '2026-12-14 09:05:00'],
        ];

        return $this->render('index', [
            'orders' => $orders,
        ]);
    }
}
