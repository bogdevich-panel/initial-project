<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\dto\PageRequest;
use app\interfaces\CsvExportServiceInterface;
use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\services\OrderExportServiceInterface;
use app\modules\orders\services\OrderServiceInterface;
use yii\base\Module as BaseModule;
use yii\web\Controller;
use yii\web\Request;
use yii\web\Response;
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
     * @var OrderExportServiceInterface
     */
    private $orderExportService;

    /**
     * @var CsvExportServiceInterface
     */
    private $csvExportService;

    /**
     * @param string $id
     * @param BaseModule $module
     * @param OrderServiceInterface $orderService
     * @param OrderSearchAssembler $searchAssembler
     * @param OrderListItemPresenter $orderListItemPresenter
     * @param OrderExportServiceInterface $orderExportService
     * @param CsvExportServiceInterface $csvExportService
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        OrderSearchAssembler $searchAssembler,
        OrderListItemPresenter $orderListItemPresenter,
        OrderExportServiceInterface $orderExportService,
        CsvExportServiceInterface $csvExportService,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchAssembler = $searchAssembler;
        $this->orderListItemPresenter = $orderListItemPresenter;
        $this->orderExportService = $orderExportService;
        $this->csvExportService = $csvExportService;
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
        $searchForm = $this->createSearchForm($queryParams);

        $pageRequest = PageRequest::fromQueryParams($queryParams, (int) env('ORDERS_PER_PAGE', 100));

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
            'exportRoute' => '/orders/export',
        ]);
    }

    /**
     * Выгружает CSV со всеми заказами, подходящими под текущие фильтры.
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws UnprocessableEntityHttpException
     */
    public function actionExport(Request $request): Response
    {
        $searchForm = $this->createSearchForm($request->get());
        $criteria = $this->searchAssembler->toSearchCriteria($searchForm);

        return $this->csvExportService->createResponse(
            $this->orderExportService->getFileName(),
            $this->orderExportService->getHeaders(),
            $this->orderExportService->getRows($criteria)
        );
    }

    /**
     * Разбирает и валидирует query-параметры поиска.
     *
     * @param array<string, mixed> $queryParams
     *
     * @return OrderSearchForm
     *
     * @throws UnprocessableEntityHttpException
     */
    private function createSearchForm(array $queryParams): OrderSearchForm
    {
        try {
            $searchForm = OrderSearchForm::fromQueryParams($queryParams);
            if (!$searchForm->validate()) {
                throw new OrderSearchValidationException($searchForm->getFirstErrors());
            }
        } catch (OrderSearchValidationException $e) {
            throw new UnprocessableEntityHttpException($e->getMessage(), 0, $e);
        }

        return $searchForm;
    }
}
