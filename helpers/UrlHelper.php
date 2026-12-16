<?php
declare(strict_types=1);

namespace app\helpers;

use yii\helpers\Url;

/**
 * Хелпер для генерации URL.
 */
class UrlHelper
{
    /**
     * Собирает URL маршрута с параметрами.
     *
     * Текущие параметры сохраняются, переопределения применяются поверх.
     * Пустые значения (null, '' или []) не попадают в URL.
     *
     * @param string $route маршрут, например '/orders/list/index'
     * @param array $currentParams текущие параметры URL
     * @param array $overrides параметры, которые нужно переопределить
     * @return string
     */
    public static function buildUrl(string $route, array $currentParams = [], array $overrides = []): string
    {
        $params = array_merge($currentParams, $overrides);

        $routeParams = [$route];
        foreach ($params as $name => $value) {
            if ($value === null || $value === '' || $value === []) {
                continue;
            }

            $routeParams[$name] = $value;
        }

        return Url::to($routeParams);
    }
}
