<?php
declare(strict_types=1);

require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/project/models/Page.php';
require_once __DIR__ . '/project/models/Product.php';
require_once __DIR__ . '/project/controllers/HomeController.php';
require_once __DIR__ . '/project/controllers/ProductController.php';

$home = new HomeController();
$products = new ProductController();
$router = new Router();
$router->get('/', [$home, 'index']);
$router->get('/products', [$products, 'index']);
$router->get('/product', [$products, 'show']);

$route = (string)($_GET['route'] ?? '/');
$router->dispatch($route);
