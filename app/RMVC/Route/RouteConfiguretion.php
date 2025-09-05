<?php

namespace App\RMVC\Route;

class RouteConfiguretion
{
    public string $route;
    public string $controller;
    public string $action;

    private string $name;
    private string $middleware;


    public function __construct(string $route, string $controller, string $action){
        $this->route = $route;
        $this->controller = $controller;
        $this->action = $action;

    }

    public function name(string $name){
        $this->name = $name;
        return $this;
    }

    public function middleware(string $middleware){
        $this->middleware = $middleware;
        return $this;
   
    }
}