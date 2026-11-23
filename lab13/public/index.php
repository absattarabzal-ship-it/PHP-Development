<?php
declare(strict_types=1);

use App\Controller\MediaController;
use App\Database\ConnectionFactory;
use App\Http\Response;
use App\Repository\MediaRepository;
use App\Routing\Router;
use App\View\Renderer;

require dirname(__DIR__) . '/vendor/autoload.php';

session_start();

$renderer   = new Renderer(dirname(__DIR__) . '/templates');
$repository = new MediaRepository(ConnectionFactory::create());
$controller = new MediaController($repository, $renderer);
$router     = new Router();

require dirname(__DIR__) . '/config/routes.php';

try {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $response = $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
} catch (Throwable $error) {
    error_log((string) $error);
    $response = Response::html('<h1>500 Внутренняя ошибка сервера</h1>', 500);
}

$response->send();