<?php declare(strict_types=1);

use app\modules\orders\forms\OrderSearchForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $searchFormAction */
/** @var string $searchValue */
/** @var string $searchField */
/** @var array $filter */

$searchFields = [
    OrderSearchForm::DEFAULT_SEARCH_FIELD => 'Order ID',
    'link' => 'Link',
    'username' => 'Username',
];
?>
<form class="form-inline" action="<?= Html::encode($searchFormAction) ?>" method="get">
    <?php foreach ($filter as $filterName => $filterValue): ?>
        <?php if (!is_array($filterValue)): ?>
            <input type="hidden" name="filter[<?= Html::encode($filterName) ?>]"
                   value="<?= Html::encode($filterValue) ?>">
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="input-group">
        <input type="text" name="search[value]" class="form-control" value="<?= Html::encode($searchValue) ?>"
               placeholder="<?= Yii::t('orders', 'Search orders') ?>">
        <span class="input-group-btn search-select-wrap">
            <select class="form-control search-select" name="search[field]">
                <?php foreach ($searchFields as $value => $label): ?>
                    <option value="<?= Html::encode($value) ?>"<?= $searchField === $value ? ' selected' : '' ?>>
                        <?= Yii::t('orders', $label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-default">
                <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
            </button>
        </span>
    </div>
</form>
