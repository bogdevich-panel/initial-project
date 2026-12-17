<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\dto\PageRequest;
use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\services\OrderServiceInterface;
use yii\base\Module as BaseModule;
use yii\web\Controller;
use yii\web\Request;
use yii\web\UnprocessableEntityHttpException;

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
     * @var OrderSearchAssembler
     */
    private $searchAssembler;

    /**
     * @var OrderListItemPresenter
     */
    private $orderListItemPresenter;

    /**
     * @param string $id
     * @param BaseModule $module
     * @param OrderServiceInterface $orderService
     * @param OrderSearchAssembler $searchAssembler
     * @param OrderListItemPresenter $orderListItemPresenter
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        OrderSearchAssembler $searchAssembler,
        OrderListItemPresenter $orderListItemPresenter,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchAssembler = $searchAssembler;
        $this->orderListItemPresenter = $orderListItemPresenter;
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
        $queryParams = $request->get();

        try {
            $searchForm = OrderSearchForm::fromQueryParams($queryParams);
            if (!$searchForm->validate()) {
                throw new OrderSearchValidationException($searchForm->getFirstErrors());
            }
        } catch (OrderSearchValidationException $e) {
            throw new UnprocessableEntityHttpException($e->getMessage(), 0, $e);
        }

        $pageRequest = PageRequest::fromQueryParams($queryParams, env('ORDERS_PER_PAGE', 100));

        $ordersList = $this->orderService->getOrdersList(
            $this->searchAssembler->toSearchCriteria($searchForm),
            $pageRequest
        );

        $orderItems = $this->orderListItemPresenter->presentMany(
            $ordersList->getOrders(),
            $ordersList->getServiceCounters()
        );

        return $this->render('index', [
            'ordersList' => $ordersList,
            'orderItems' => $orderItems,
            'searchState' => $this->searchAssembler->toSearchState($searchForm),
            'route' => '/' . $this->getRoute(),
        ]);
    }
}
