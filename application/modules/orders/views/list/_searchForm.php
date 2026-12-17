<?php declare(strict_types=1);

use app\helpers\UrlHelper;
use app\modules\orders\dto\OrderSearchState;
use app\modules\orders\enums\OrderSearchField;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $route */
/** @var OrderSearchState $searchState */

$searchFormAction = UrlHelper::buildUrl($route, $searchState->withSearch(null, null));
?>
<form class="form-inline" action="<?= Html::encode($searchFormAction) ?>" method="get">
    <?php if ($searchState->getStatus() !== null): ?>
        <input type="hidden" name="status" value="<?= Html::encode((string)$searchState->getStatus()) ?>">
    <?php endif; ?>
    <?php if ($searchState->getServiceId() !== null): ?>
        <input type="hidden" name="service" value="<?= Html::encode((string)$searchState->getServiceId()) ?>">
    <?php endif; ?>
    <?php if ($searchState->getMode() !== null): ?>
        <input type="hidden" name="mode" value="<?= Html::encode($searchState->getMode()) ?>">
    <?php endif; ?>
    <div class="input-group">
        <input type="text" name="search[value]" class="form-control"
               value="<?= Html::encode((string)$searchState->getSearchValue()) ?>"
               placeholder="<?= Yii::t('orders', 'search.placeholder') ?>">
        <span class="input-group-btn search-select-wrap">
            <select class="form-control search-select" name="search[field]">
                <?php foreach (OrderSearchField::getLabels() as $value => $label): ?>
                    <option value="<?= Html::encode($value) ?>"<?= $searchState->getSearchField() === $value ? ' selected' : '' ?>>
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
