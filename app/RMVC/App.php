<?php

namespace App\RMVC;

use App\RMVC\Route\Route;
use App\RMVC\Route\RouteDispatcher;

class App
{
    public static function run()
    {
        
                     
            

        $requestMethod = ucfirst(strtolower($_SERVER["REQUEST_METHOD"]));
        $methodName = 'getRoutes' . $requestMethod;
        $routes = Route::{$methodName}(); 
        foreach ($routes as $routeConfiguration) {
            $routeDispatcher = new RouteDispatcher($routeConfiguration);
            $routeDispatcher->procces();
        }

        

    }
}
