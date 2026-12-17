<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\dto\PageRequest;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\forms\OrderSearchForm;
use app\modules\orders\Module;
use app\modules\orders\services\OrderServiceInterface;
use yii\base\Module as BaseModule;
use yii\web\Controller;
use yii\web\Request;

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
     * @param BaseModule $module
     * @param OrderServiceInterface $orderService
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        array $config = []
    ) {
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
     * @throws OrderSearchValidationException
     */
    public function actionIndex(Request $request): string
    {
        $queryParams = $request->get();

        $searchForm = OrderSearchForm::fromQueryParams($queryParams);
        if (!$searchForm->validate()) {
            throw new OrderSearchValidationException($searchForm->getFirstErrors());
        }

        /** @var Module $module */
        $module = $this->module;
        $pageRequest = PageRequest::fromQueryParams($queryParams, $module->perPage);

        $ordersList = $this->orderService->getOrdersList(
            $searchForm->toSearchCriteria(),
            $pageRequest
        );

        return $this->render('index', [
            'ordersList' => $ordersList,
            'searchState' => $searchForm->toSearchState(),
            'route' => '/' . $this->getRoute(),
        ]);
    }
}
