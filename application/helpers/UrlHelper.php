<?php
declare(strict_types=1);

namespace app\helpers;

use app\interfaces\RouteParamsInterface;
use InvalidArgumentException;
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
     * @param array|RouteParamsInterface $params текущие параметры URL
     * @param array $overrides параметры, которые нужно переопределить
     * @return string
     *
     * @throws InvalidArgumentException
     */
    public static function buildUrl(string $route, $params = [], array $overrides = []): string
    {
        if ($params instanceof RouteParamsInterface) {
            $params = $params->toRouteParams();
        }

        if (!is_array($params)) {
            throw new InvalidArgumentException(
                'Ожидается массив параметров или экземпляр ' . RouteParamsInterface::class . '.'
            );
        }

        $params = array_merge($params, $overrides);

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
