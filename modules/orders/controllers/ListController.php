<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\modules\orders\enums\OrderSearchField;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\services\OrderServiceInterface;
use yii\base\Module;
use yii\web\Controller;
use yii\web\Request;
use yii\web\UnprocessableEntityHttpException;

/**
 * Контроллер для работы со списком заказов
 */
class ListController extends Controller
{
    /**
     * Количество заказов на странице.
     */
    private const ORDERS_PER_PAGE = 100;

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
     * Отдает список заказов.
     *
     * @param Request $request
     *
     * @return string
     *
     * @throws UnprocessableEntityHttpException
     */
    public function actionIndex(Request $request): string
    {
        // процессим переданные параметры
        $search = $request->get('search', []);
        $search = is_array($search) ? $search : [];

        $searchForm = new OrderSearchForm();
        $searchForm->load([
            'status' => $request->get('status'),
            'service' => $request->get('service'),
            'mode' => $request->get('mode'),
            'searchField' => $search['field'] ?? OrderSearchField::DEFAULT_FIELD,
            'searchValue' => $search['value'] ?? null,
        ], '');

        if (!$searchForm->validate()) {
            throw new UnprocessableEntityHttpException(implode(' ', $searchForm->getFirstErrors()));
        }

        $searchCriteria = $searchForm->toSearchCriteria();
        $totalOrdersCount = $this->orderService->getOrdersTotalCounter($searchCriteria);

        $totalPages = max(1, (int)ceil($totalOrdersCount / self::ORDERS_PER_PAGE));
        $currentPage = min(max(1, (int)$request->get('page', 1)), $totalPages);
        $offset = ($currentPage - 1) * self::ORDERS_PER_PAGE;

        // собираем данные из бд
        $orders = $this->orderService->getOrders($searchCriteria, self::ORDERS_PER_PAGE, $offset);
        $serviceCountersCollection = $this->orderService->getOrderByServiceCounters();

        // отдаем во вью
        return $this->render('index', [
            'orders' => $orders,
            'serviceCountersCollection' => $serviceCountersCollection,
            'totalOrdersCount' => $totalOrdersCount,
            'currentPage' => $currentPage,
            'perPage' => self::ORDERS_PER_PAGE,
            'searchState' => $searchForm->toSearchState(),
        ]);
    }
}
