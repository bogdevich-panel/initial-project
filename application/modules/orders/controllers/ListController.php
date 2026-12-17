<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\dto\PageRequest;
use app\interfaces\CsvExportServiceInterface;
use app\modules\orders\Module;
use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\exceptions\InvalidSearchQueryException;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\presenters\OrderExportPresenter;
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
     * @var OrderExportPresenter
     */
    private $orderExportPresenter;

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
     * @param OrderExportPresenter $orderExportPresenter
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
        OrderExportPresenter $orderExportPresenter,
        CsvExportServiceInterface $csvExportService,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchAssembler = $searchAssembler;
        $this->orderListItemPresenter = $orderListItemPresenter;
        $this->orderExportService = $orderExportService;
        $this->orderExportPresenter = $orderExportPresenter;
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
        $criteria = $this->createSearchCriteria($searchForm);

        $perPage = $this->module instanceof Module ? $this->module->getPerPage() : 100;
        $pageRequest = PageRequest::fromQueryParams($queryParams, $perPage);

        $ordersList = $this->orderService->getOrdersList($criteria, $pageRequest);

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
        $criteria = $this->createSearchCriteria($searchForm);

        $orders = $this->orderExportService->getOrdersForExport($criteria);
        $serviceCounters = $this->orderExportService->getServiceCounters($criteria);

        return $this->csvExportService->createResponse(
            $this->orderExportService->getFileName(),
            $this->orderExportPresenter->getHeaders(),
            $this->orderExportPresenter->presentRows($orders, $serviceCounters)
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

    /**
     * Собирает критерии поиска, преобразуя ошибки поискового запроса в 422.
     *
     * @param OrderSearchForm $searchForm
     *
     * @return OrderSearchCriteria
     *
     * @throws UnprocessableEntityHttpException
     */
    private function createSearchCriteria(OrderSearchForm $searchForm): OrderSearchCriteria
    {
        try {
            return $this->searchAssembler->toSearchCriteria($searchForm);
        } catch (InvalidSearchQueryException $e) {
            throw new UnprocessableEntityHttpException($e->getMessage(), 0, $e);
        }
    }
}
