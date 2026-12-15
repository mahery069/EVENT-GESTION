<?php

use app\controllers\EventController;
use app\controllers\RegistrationController;
use app\controllers\PaymentController;
use app\controllers\DashboardController;
use app\controllers\TrashController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\VerifiedEmailMiddleware;

/** 
 * @var \flight\net\Router $router 
 */

$router->get('/events', [EventController::class, 'index']);
$router->get('/events/@id:[0-9]+', [EventController::class, 'show']);

$router->group('/events', function($router) {
    $router->post('/@id:[0-9]+/register', [RegistrationController::class, 'store']);
}, [AuthMiddleware::class, VerifiedEmailMiddleware::class]);

$router->group('/events', function($router) {
    $router->post('/@id:[0-9]+/cancel', [RegistrationController::class, 'cancel']);
}, [AuthMiddleware::class]);

$router->group('/events', function($router) {
    $router->get('/create', [EventController::class, 'create']);
    $router->post('/', [EventController::class, 'store']);
    $router->get('/@id:[0-9]+/edit', [EventController::class, 'edit']);
    $router->post('/@id:[0-9]+', [EventController::class, 'update']);
    $router->post('/@id:[0-9]+/delete', [EventController::class, 'destroy']);
}, [AuthMiddleware::class, new RoleMiddleware('organisateur', 'responsable', 'administrateur')]);

$router->group('/registrations', function($router) {
    $router->get('/@id:[0-9]+/payments', [PaymentController::class, 'index']);
    $router->get('/@id:[0-9]+/payments/create', [PaymentController::class, 'create']);
    $router->post('/@id:[0-9]+/payments', [PaymentController::class, 'store']);
}, [AuthMiddleware::class, VerifiedEmailMiddleware::class]);

$router->group('/dashboard', function($router) {
    $router->get('/', [DashboardController::class, 'index']);
    $router->get('/chart-data', [DashboardController::class, 'chartData']);
}, [AuthMiddleware::class, new RoleMiddleware('responsable', 'administrateur')]);

$router->group('/my-registrations', function($router) {
    $router->get('/', [RegistrationController::class, 'myRegistrations']);
}, [AuthMiddleware::class]);

$router->group('/registrations', function($router) {
    $router->get('/', [RegistrationController::class, 'index']);
}, [AuthMiddleware::class, new RoleMiddleware('organisateur', 'responsable', 'administrateur')]);

$router->group('/trash', function($router) {
    $router->get('', [TrashController::class, 'listTrashed']);
    $router->post('/@id:[0-9]+/restore', [TrashController::class, 'restore']);
    $router->post('/@id:[0-9]+/purge', [TrashController::class, 'purge']);
}, [AuthMiddleware::class, new RoleMiddleware('organisateur', 'responsable', 'administrateur')]);
