<?php declare(strict_types=1);

use app\dto\Pagination;
use app\helpers\UrlHelper;
use app\interfaces\RouteParamsInterface;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var RouteParamsInterface $routeParams */
/** @var Pagination $pagination */

$currentPage = $pagination->getCurrentPage();
$totalPages = $pagination->getTotalPages();
$from = $pagination->getFrom();
$to = $pagination->getTo();
?>
<div class="row">
    <div class="col-sm-8">

        <nav>
            <ul class="pagination">
                <li<?= $currentPage <= 1 ? ' class="disabled"' : '' ?>>
                    <?php if ($currentPage <= 1): ?>
                        <span aria-label="<?= Yii::t('app', 'pagination.previous') ?>">&laquo;</span>
                    <?php else: ?>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $currentPage - 1])) ?>" aria-label="<?= Yii::t('app', 'pagination.previous') ?>">&laquo;</a>
                    <?php endif; ?>
                </li>
                <?php foreach ($pagination->getPageNumbers() as $page): ?>
                    <li<?= $page === $currentPage ? ' class="active"' : '' ?>>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $page])) ?>"><?= $page ?></a>
                    </li>
                <?php endforeach; ?>
                <li<?= $currentPage >= $totalPages ? ' class="disabled"' : '' ?>>
                    <?php if ($currentPage >= $totalPages): ?>
                        <span aria-label="<?= Yii::t('app', 'pagination.next') ?>">&raquo;</span>
                    <?php else: ?>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $currentPage + 1])) ?>" aria-label="<?= Yii::t('app', 'pagination.next') ?>">&raquo;</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>

    </div>
    <div class="col-sm-4 pagination-counters">
        <?php if ($totalPages <= 1): ?>
            <?= Yii::t('app', 'pagination.total', ['total' => $pagination->getTotalCount()]) ?>
        <?php else: ?>
            <?= Yii::t('app', 'pagination.range', [
                'from' => $from,
                'to' => $to,
                'total' => $pagination->getTotalCount(),
            ]) ?>
        <?php endif; ?>
    </div>

</div>
