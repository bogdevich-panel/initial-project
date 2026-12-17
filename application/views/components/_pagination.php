<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\interfaces\RouteParamsInterface;
use yii\data\Pagination;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var RouteParamsInterface $routeParams */
/** @var Pagination $pagination */

$totalCount = $pagination->totalCount;
$totalPages = max(1, $pagination->getPageCount());
$currentPage = $pagination->getPage() + 1;
$from = $totalCount === 0 ? 0 : $pagination->getOffset() + 1;
$to = min($pagination->getOffset() + $pagination->getPageSize(), $totalCount);

$windowSize = 10;
$windowStart = max(1, $currentPage - (int)floor($windowSize / 2));
$windowEnd = min($totalPages, $windowStart + $windowSize - 1);
$windowStart = max(1, $windowEnd - $windowSize + 1);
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
                <?php foreach (range($windowStart, $windowEnd) as $page): ?>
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
            <?= Yii::t('app', 'pagination.total', ['total' => $totalCount]) ?>
        <?php else: ?>
            <?= Yii::t('app', 'pagination.range', [
                'from' => $from,
                'to' => $to,
                'total' => $totalCount,
            ]) ?>
        <?php endif; ?>
    </div>

</div>
