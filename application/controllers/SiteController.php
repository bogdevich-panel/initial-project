<?php
declare(strict_types=1);

namespace app\controllers;

use app\services\ExceptionMessageTranslator;
use Yii;
use yii\base\Module;
use yii\base\UserException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Контроллер общесистемных страниц.
 */
class SiteController extends Controller
{
    /**
     * @var string
     */
    public $layout = '@app/views/layouts/main';

    /**
     * @var ExceptionMessageTranslator
     */
    private $exceptionMessageTranslator;

    /**
     * @param string $id
     * @param Module $module
     * @param ExceptionMessageTranslator $exceptionMessageTranslator
     * @param array $config
     */
    public function __construct(
        string $id,
        Module $module,
        ExceptionMessageTranslator $exceptionMessageTranslator,
        array $config = []
    ) {
        $this->exceptionMessageTranslator = $exceptionMessageTranslator;
        parent::__construct($id, $module, $config);
    }

    /**
     * Отображает ошибку приложения в общем layout.
     *
     * @return string
     */
    public function actionError(): string
    {
        $exception = Yii::$app->getErrorHandler()->exception;
        if ($exception === null) {
            $exception = new NotFoundHttpException(Yii::t('app', 'error.not_found'));
        }

        Yii::$app->getResponse()->setStatusCodeByException($exception);

        $message = $exception instanceof UserException
            ? $this->exceptionMessageTranslator->translate($exception)
            : Yii::t('app', 'error.internal');

        if ($message === '') {
            $message = $exception instanceof NotFoundHttpException
                ? Yii::t('app', 'error.not_found')
                : Yii::t('app', 'error.internal');
        }

        $this->view->title = Yii::t('app', 'error.title');
        $this->view->params['exceptionMessage'] = $message;

        return $this->render('error');
    }
}
