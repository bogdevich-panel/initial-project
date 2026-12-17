<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\interfaces\RouteParamsInterface;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var RouteParamsInterface $routeParams */
/** @var int $currentPage */
/** @var int $totalCount */
?>
<div class="row">
    <div class="col-sm-8">

        <nav>
            <ul class="pagination">
                <li class="disabled"><a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => max(1, $currentPage - 1)])) ?>" aria-label="<?= Yii::t('app', 'Previous') ?>">&laquo;</a></li>
                <?php for ($page = 1; $page <= 10; $page++): ?>
                    <li<?= $page === $currentPage ? ' class="active"' : '' ?>><a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $page])) ?>"><?= $page ?></a></li>
                <?php endfor; ?>
                <li><a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $currentPage + 1])) ?>" aria-label="<?= Yii::t('app', 'Next') ?>">&raquo;</a></li>
            </ul>
        </nav>

    </div>
    <div class="col-sm-4 pagination-counters">
        <?= Yii::t('app', '{from} to {to} of {total}', [
                'from' => 1,
                'to' => 100,
                'total' => $totalCount,
        ]) ?>
    </div>

</div>
