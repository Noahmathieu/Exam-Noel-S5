<?php

use app\controllers\ApiExampleController;
use app\controllers\ChambreController;
use app\controllers\AuthController;
use app\controllers\UserController;
use app\controllers\ClientEspaceController;
use app\controllers\ReservationController;
use app\controllers\ClientController;
use app\controllers\AdminDashboardController;
use app\controllers\ProfileController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\IdempotencyMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Applique les en-têtes de sécurité et la protection contre les envois répétés à toutes les routes.
$router->group('', function (Router $router) use ($app) {

    $router->get('/hello-world/@name', function ($name) {
        echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
    });

    $router->group('/api', function () use ($router) {
        $router->get('/users', [ApiExampleController::class, 'getUsers']);
        $router->get('/users/@id:[0-9]+', [ApiExampleController::class, 'getUser']);
        $router->post('/users/@id:[0-9]+', [ApiExampleController::class, 'updateUser']);
    });
});
