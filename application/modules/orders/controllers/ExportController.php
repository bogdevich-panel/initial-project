<?php
declare(strict_types=1);

namespace app\modules\orders\controllers;

use app\interfaces\CsvExportServiceInterface;
use app\modules\orders\exceptions\InvalidSearchQueryException;
use app\modules\orders\exceptions\OrderSearchValidationException;
use app\modules\orders\interfaces\OrderServiceInterface;
use app\modules\orders\presenters\OrderExportPresenter;
use app\modules\orders\services\OrderSearchResolver;
use app\services\ExceptionMessageTranslator;
use yii\base\Module as BaseModule;
use yii\web\Controller;
use yii\web\Request;
use yii\web\Response;
use yii\web\UnprocessableEntityHttpException;

/**
 * Контроллер выгрузки списка заказов в CSV.
 */
class ExportController extends Controller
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
     * @param OrderSearchResolver $searchResolver
     * @param OrderExportPresenter $orderExportPresenter
     * @param CsvExportServiceInterface $csvExportService
     * @param ExceptionMessageTranslator $exceptionMessageTranslator
     * @param array $config
     */
    public function __construct(
        string $id,
        BaseModule $module,
        OrderServiceInterface $orderService,
        OrderSearchResolver $searchResolver,
        OrderExportPresenter $orderExportPresenter,
        CsvExportServiceInterface $csvExportService,
        ExceptionMessageTranslator $exceptionMessageTranslator,
        array $config = []
    ) {
        $this->orderService = $orderService;
        $this->searchResolver = $searchResolver;
        $this->orderExportPresenter = $orderExportPresenter;
        $this->csvExportService = $csvExportService;
        $this->exceptionMessageTranslator = $exceptionMessageTranslator;
        parent::__construct($id, $module, $config);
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
    public function actionIndex(Request $request): Response
    {
        try {
            $searchRequest = $this->searchResolver->resolve($request->get());
        } catch (OrderSearchValidationException | InvalidSearchQueryException $e) {
            throw new UnprocessableEntityHttpException(
                $this->exceptionMessageTranslator->translate($e),
                0,
                $e
            );
        }

        $orders = $this->orderService->getOrdersForExport($searchRequest->getCriteria());

        return $this->csvExportService->createResponse(
            $this->orderExportPresenter->getFileName(),
            $this->orderExportPresenter->getHeaders(),
            $this->orderExportPresenter->presentRows($orders)
        );
    }
}
