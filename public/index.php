<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
spl_autoload_register(function ($class) {
    foreach ([__DIR__.'/../app/core/'.$class.'.php', __DIR__.'/../app/models/'.$class.'.php'] as $file) {
        if (is_file($file)) { require_once $file; return; }
    }
});
require_once __DIR__ . '/../app/helpers/functions.php';
ErrorHandler::init();
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}
$router=new Router();
$router->add('GET','/','Home','index');
$router->add('GET','/couriers/list','Couriers','list');
$router->add('GET','/couriers/create','Couriers','create');
$router->add('POST','/couriers/create','Couriers','create');
$router->add('GET','/couriers/edit/(\\d+)','Couriers','edit');
$router->add('POST','/couriers/edit/(\\d+)','Couriers','edit');
$router->add('GET','/orders/list','Orders','list');
$router->add('GET','/orders/create','Orders','create');
$router->add('POST','/orders/create','Orders','create');
$router->add('GET','/orders/edit/(\\d+)','Orders','edit');
$router->add('POST','/orders/edit/(\\d+)','Orders','edit');
$router->add('GET','/orders/view/(\\d+)','Orders','view');
$router->add('GET','/api/orders','Api','orders');
$router->dispatch($_SERVER['REQUEST_URI'] ?? '/');
