<?php

namespace App\RMVC\Route;

class Route
{
    private static array $routesGet = [];
    private static array $routesPost = [];

    public static function getRoutesGet(): array
    {
        return self::$routesGet;
    }

    public static function get(string $route, array $controller): RouteConfiguretion{
        $routeConfiguretion = new RouteConfiguretion($route, $controller[0], $controller[1]);
        self::$routesGet[] = $routeConfiguretion;
        // var_dump($routeConfiguretion);
        return $routeConfiguretion;
    }

    public static function getRoutesPost(): array
    {
        return self::$routesPost;
    }
    public static function post(string $route, array $controller): RouteConfiguretion{
        $routeConfiguretion = new RouteConfiguretion($route, $controller[0], $controller[1]);
        self::$routesPost[] = $routeConfiguretion;
        // var_dump($routeConfiguretion);
        return $routeConfiguretion;
    }

        public static function redirect($url)
    {
        header('Location: '.$url);
    }
}
