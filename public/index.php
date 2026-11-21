<?php
declare(strict_types=1);

$config = require dirname(__DIR__) . '/bootstrap/app.php';
require dirname(__DIR__) . '/app/Helpers/helpers.php';

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Router;

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';
$router->dispatch(new Request());
