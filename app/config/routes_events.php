<?php

use app\controllers\EventController;
use app\controllers\RegistrationController;
use app\controllers\PaymentController;
use app\controllers\DashboardController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;

/** 
 * @var \flight\net\Router $router 
 */

// Routes publiques - Liste des événements
$router->get('/events', [EventController::class, 'index']);
$router->get('/events/@id:[0-9]+', [EventController::class, 'show']);

// Routes protégées - Inscription (participant connecté)
$router->group('/events', function($router) {
    $router->post('/@id:[0-9]+/register', [RegistrationController::class, 'store']);
    $router->post('/@id:[0-9]+/cancel', [RegistrationController::class, 'cancel']);
}, [AuthMiddleware::class]);

// Routes organisateur - Création et modification d'événements
$router->group('/events', function($router) {
    $router->get('/create', [EventController::class, 'create']);
    $router->post('/', [EventController::class, 'store']);
    $router->get('/@id:[0-9]+/edit', [EventController::class, 'edit']);
    $router->post('/@id:[0-9]+', [EventController::class, 'update']);
    $router->post('/@id:[0-9]+/delete', [EventController::class, 'destroy']);
}, [AuthMiddleware::class, RoleMiddleware::class . ':organisateur,responsable,administrateur']);

// Routes paiements (participant connecté)
$router->group('/registrations', function($router) {
    $router->get('/@id:[0-9]+/payments', [PaymentController::class, 'index']);
    $router->get('/@id:[0-9]+/payments/create', [PaymentController::class, 'create']);
    $router->post('/@id:[0-9]+/payments', [PaymentController::class, 'store']);
}, [AuthMiddleware::class]);

// Routes tableau de bord (responsable et administrateur)
$router->group('/dashboard', function($router) {
    $router->get('/', [DashboardController::class, 'index']);
    $router->get('/chart-data', [DashboardController::class, 'chartData']);
}, [AuthMiddleware::class, RoleMiddleware::class . ':responsable,administrateur']);

// Routes inscriptions (participant - voit ses inscriptions)
$router->group('/my-registrations', function($router) {
    $router->get('/', [RegistrationController::class, 'myRegistrations']);
}, [AuthMiddleware::class]);

// Routes gestion des inscriptions (organisateur, responsable, admin)
$router->group('/registrations', function($router) {
    $router->get('/', [RegistrationController::class, 'index']);
}, [AuthMiddleware::class, RoleMiddleware::class . ':organisateur,responsable,administrateur']);
