<?php

use App\RMVC\App;

session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ .'/../routes/web.php';

(new App)->run();
