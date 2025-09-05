<?php
namespace App\RMVC\Route;

class RouteDispatcher
{
    private string $requestUri = '/';
    private array $paramMap = [];
    private array $paraamRequestMap = [];
    private RouteConfiguretion $routeConfiguretion;
    
    public function __construct(RouteConfiguretion $routeConfiguretion)
    {
        $this->routeConfiguretion = $routeConfiguretion;
    }
    
    public function procces()
    {  
        $this->saveRequestUri();
        $this->setParamMap();
        $this->makeRegexRequest();
        $this->run();
    }
    
    public function saveRequestUri()
{
    // Получаем чистый URI без query-параметров
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Удаляем префикс /public/index.php если он есть
    $baseScript = '/public/index.php';
    if (strpos($uri, $baseScript) === 0) {
        $uri = substr($uri, strlen($baseScript));
                    echo '<pre>';
            var_dump($uri);
            echo '</pre>';
    }
    
    // Очищаем от начальных и конечных слэшей
    $this->requestUri = $this->clean($uri);
    
    // Очищаем маршрут конфигурации
    $this->routeConfiguretion->route = $this->clean($this->routeConfiguretion->route);
}
    
    public function clean($str): string
    {
        return preg_replace('/(^\/)|(\/$)/', '', $str);
    }
    
    private function setParamMap()
    {
        // Разбиваем маршрут на сегменты и фильтруем пустые
        $routeArray = array_filter(explode('/', $this->routeConfiguretion->route));
        $routeArray = array_values($routeArray); // Переиндексируем массив
        
        foreach ($routeArray as $paramKey => $param) {
            if (preg_match('/{.*}/', $param)) {
                $this->paramMap[$paramKey] = preg_replace('/(^{)|(}$)/', '', $param);
            }
        }
    }
    
    private function makeRegexRequest()
    {
        // Разбиваем URI на сегменты и фильтруем пустые
        $requestUriArray = array_filter(explode('/', $this->requestUri));
        $requestUriArray = array_values($requestUriArray);

        foreach ($this->paramMap as $paramKey => $param) {
        
            if(!isset($requestUriArray[$paramKey])) {
                return;
            }
            $this->paraamRequestMap[$param] = $requestUriArray[$paramKey];
            $requestUriArray[$paramKey] = '{.*}';
                    
        }

        $this->requestUri = implode('/', $requestUriArray);
        $this->prepareRegex();



        
        // Здесь должна быть логика сопоставления маршрута...
    }

    private function prepareRegex()
    {
        $this->requestUri = str_replace('/','\/',$this->requestUri);
    }

    private function run()
    {
        if(preg_match("/$this->requestUri/", $this->routeConfiguretion->route)){
            $this->render();
        }
    }

    private function render()
    {
        $ClasssName = $this->routeConfiguretion->controller;
        $action = $this->routeConfiguretion->action;
        print((new $ClasssName)->$action(...$this->paraamRequestMap));


        die();
    }


}