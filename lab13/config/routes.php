<?php
declare(strict_types=1);

use App\Controller\MediaController;
use App\Routing\Router;

/** @var Router $router */
/** @var MediaController $controller */

$router->get('/', fn () => $controller->index($_GET));
$router->get('/media', fn () => $controller->index($_GET));
$router->get('/media/create', fn () => $controller->create());
$router->post('/media', fn () => $controller->store($_POST));
$router->get('/media/{id}', fn (string $id) => $controller->show($id));
$router->get('/media/{id}/edit', fn (string $id) => $controller->edit($id));
$router->post('/media/{id}/edit', fn (string $id) => $controller->update($id, $_POST));
$router->post('/media/{id}/delete', fn (string $id) => $controller->destroy($id, $_POST));