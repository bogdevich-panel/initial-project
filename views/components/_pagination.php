<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\interfaces\RouteParamsInterface;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var RouteParamsInterface $routeParams */
/** @var int $currentPage */
/** @var int $totalCount */
/** @var int $perPage */

$totalPages = max(1, (int)ceil($totalCount / max(1, $perPage)));
$currentPage = min(max(1, $currentPage), $totalPages);

$windowSize = 10;
$windowStart = max(1, $currentPage - (int)floor($windowSize / 2));
$windowEnd = min($totalPages, $windowStart + $windowSize - 1);
$windowStart = max(1, $windowEnd - $windowSize + 1);

$from = $totalCount === 0 ? 0 : ($currentPage - 1) * $perPage + 1;
$to = min($currentPage * $perPage, $totalCount);
?>
<div class="row">
    <div class="col-sm-8">

        <nav>
            <ul class="pagination">
                <li<?= $currentPage <= 1 ? ' class="disabled"' : '' ?>>
                    <?php if ($currentPage <= 1): ?>
                        <span aria-label="<?= Yii::t('app', 'Previous') ?>">&laquo;</span>
                    <?php else: ?>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $currentPage - 1])) ?>" aria-label="<?= Yii::t('app', 'Previous') ?>">&laquo;</a>
                    <?php endif; ?>
                </li>
                <?php for ($page = $windowStart; $page <= $windowEnd; $page++): ?>
                    <li<?= $page === $currentPage ? ' class="active"' : '' ?>>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $page])) ?>"><?= $page ?></a>
                    </li>
                <?php endfor; ?>
                <li<?= $currentPage >= $totalPages ? ' class="disabled"' : '' ?>>
                    <?php if ($currentPage >= $totalPages): ?>
                        <span aria-label="<?= Yii::t('app', 'Next') ?>">&raquo;</span>
                    <?php else: ?>
                        <a href="<?= Html::encode(UrlHelper::buildUrl($route, $routeParams, ['page' => $currentPage + 1])) ?>" aria-label="<?= Yii::t('app', 'Next') ?>">&raquo;</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>

    </div>
    <div class="col-sm-4 pagination-counters">
        <?= Yii::t('app', '{from} to {to} of {total}', [
            'from' => $from,
            'to' => $to,
            'total' => $totalCount,
        ]) ?>
    </div>

</div>
