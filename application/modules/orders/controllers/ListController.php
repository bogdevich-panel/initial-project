<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\interfaces\CsvExportServiceInterface;
use app\modules\orders\assemblers\OrderSearchAssembler;
use app\modules\orders\dto\OrderSearchCriteria;
use app\modules\orders\exceptions\InvalidSearchQueryException;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\interfaces\OrderServiceInterface;
use app\modules\orders\presenters\OrderExportPresenter;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\services\ExceptionMessageTranslator;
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
     * @var OrderExportPresenter
     */
    private $orderExportPresenter;

    /**
     * @var CsvExportServiceInterface
     */
    private $csvExportService;

    /**
     * @var ExceptionMessageTranslator
     */
    private $exceptionMessageTranslator;

    /**
     * @param string $id
     * @param BaseModule $module
     * @param OrderServiceInterface $orderService
     * @param OrderSearchAssembler $searchAssembler
     * @param OrderListItemPresenter $orderListItemPresenter
     * @param OrderExportPresenter $orderExportPresenter
     * @param CsvExportServiceInterface $csvExportService
     * @param ExceptionMessageTranslator $exceptionMessageTranslator
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        OrderSearchAssembler $searchAssembler,
        OrderListItemPresenter $orderListItemPresenter,
        OrderExportPresenter $orderExportPresenter,
        CsvExportServiceInterface $csvExportService,
        ExceptionMessageTranslator $exceptionMessageTranslator,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchAssembler = $searchAssembler;
        $this->orderListItemPresenter = $orderListItemPresenter;
        $this->orderExportPresenter = $orderExportPresenter;
        $this->csvExportService = $csvExportService;
        $this->exceptionMessageTranslator = $exceptionMessageTranslator;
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

        $pageParam = $queryParams['page'] ?? 1;
        $page = is_scalar($pageParam) ? max(1, (int)$pageParam) : 1;

        $ordersList = $this->orderService->getOrdersList(
            $criteria,
            $page,
            $this->module->getPerPage()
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
        $criteria = $this->createSearchCriteria($searchForm);

        $orders = $this->orderService->getOrdersForExport($criteria);

        return $this->csvExportService->createResponse(
            $this->orderExportPresenter->getFileName(),
            $this->orderExportPresenter->getHeaders(),
            $this->orderExportPresenter->presentRows($orders)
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
            throw new UnprocessableEntityHttpException(
                $this->exceptionMessageTranslator->translate($e),
                0,
                $e
            );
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
            throw new UnprocessableEntityHttpException(
                $this->exceptionMessageTranslator->translate($e),
                0,
                $e
            );
        }
    }
}
