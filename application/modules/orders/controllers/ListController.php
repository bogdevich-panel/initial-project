<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\modules\orders\exceptions\InvalidSearchQueryException;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\interfaces\OrderServiceInterface;
use app\modules\orders\presenters\OrderListItemPresenter;
use app\modules\orders\services\OrderSearchResolver;
use app\services\ExceptionMessageTranslator;
use Yii;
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
     * @var OrderSearchResolver
     */
    private $searchResolver;

    /**
     * @var OrderListItemPresenter
     */
    private $orderListItemPresenter;

    /**
     * @var ExceptionMessageTranslator
     */
    private $exceptionMessageTranslator;

    /**
     * @param string $id
     * @param BaseModule $module
     * @param OrderServiceInterface $orderService
     * @param OrderSearchResolver $searchResolver
     * @param OrderListItemPresenter $orderListItemPresenter
     * @param ExceptionMessageTranslator $exceptionMessageTranslator
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        OrderSearchResolver $searchResolver,
        OrderListItemPresenter $orderListItemPresenter,
        ExceptionMessageTranslator $exceptionMessageTranslator,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchResolver = $searchResolver;
        $this->orderListItemPresenter = $orderListItemPresenter;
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

        try {
            $searchRequest = $this->searchResolver->resolve($queryParams);
        } catch (InvalidSearchQueryException $e) {
            // Невалидный поиск показываем на той же странице списка без применения поиска.
            $fallbackQueryParams = $queryParams;
            unset($fallbackQueryParams['search']);
            $searchRequest = $this->searchResolver->resolve($fallbackQueryParams);
            $this->view->params['exceptionMessage'] = $this->exceptionMessageTranslator->translate($e);
            Yii::$app->getResponse()->setStatusCode(422);
        } catch (OrderSearchValidationException $e) {
            throw new UnprocessableEntityHttpException(
                $this->exceptionMessageTranslator->translate($e),
                0,
                $e
            );
        }

        $pageParam = $queryParams['page'] ?? 1;
        $page = is_scalar($pageParam) ? max(1, (int)$pageParam) : 1;

        $ordersList = $this->orderService->getOrdersList(
            $searchRequest->getCriteria(),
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
            'searchState' => $searchRequest->getState(),
            'route' => '/' . $this->getRoute(),
            'exportRoute' => '/orders/export',
        ]);
    }
}
