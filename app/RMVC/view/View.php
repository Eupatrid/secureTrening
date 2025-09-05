<?php

namespace App\RMVC\view;

class View
{
    private static string $path;
    private static ?array $data = [];

    public static function view(string $str, array $data = []): string
    {

            self::$data = $data;

            self::$path = dirname(__DIR__, 3).'/resources/views/'.str_replace('.','/', $str).'.php';
            return self::getContent();
    }

    private static function getContent():string
    {

        extract(self::$data);

        ob_start();
        include self::$path;
        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }


}