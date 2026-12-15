<?php

use app\controllers\AuthController;
use app\controllers\AdminController;
use app\controllers\CategoryController;
use app\controllers\HomeController;
use app\controllers\ParticipantController;
use app\controllers\ProfileController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\net\Router;

// Routes des comptes (connexion, inscription, profil, administration)

Flight::route('GET /', [HomeController::class, 'home']);

Flight::route('GET /register',  [AuthController::class, 'showRegister']);
Flight::route('POST /register', [AuthController::class, 'register']);

Flight::route('GET /login',  [AuthController::class, 'showLogin']);
Flight::route('POST /login', [AuthController::class, 'login']);

Flight::route('POST /logout', [AuthController::class, 'logout']);

Flight::route('GET /forgot-password',  [AuthController::class, 'showForgot']);
Flight::route('POST /forgot-password', [AuthController::class, 'forgot']);

Flight::route('GET /reset-password/@token',  [AuthController::class, 'showReset']);
Flight::route('POST /reset-password/@token', [AuthController::class, 'reset']);

Flight::route('GET /verify-email/@token', [AuthController::class, 'verifyEmail']);

Flight::group('/profile', function (Router $router) {
    $router->get('', [ProfileController::class, 'showProfile']);
    $router->post('', [ProfileController::class, 'updateProfile']);
    $router->post('/password', [ProfileController::class, 'changePassword']);
    $router->post('/preferences', [ProfileController::class, 'updatePreferences']);
    $router->post('/resend-verification', [AuthController::class, 'resendVerification']);
}, [AuthMiddleware::class]);

Flight::group('/participants', function (Router $router) {
    $router->get('', [ParticipantController::class, 'index']);
    $router->get('/create', [ParticipantController::class, 'create']);
    $router->post('', [ParticipantController::class, 'store']);
    $router->get('/@id:[0-9]+', [ParticipantController::class, 'show']);
    $router->get('/@id:[0-9]+/edit', [ParticipantController::class, 'edit']);
    $router->post('/@id:[0-9]+', [ParticipantController::class, 'update']);
    $router->get('/@id:[0-9]+/delete', [ParticipantController::class, 'confirmDelete']);
    $router->post('/@id:[0-9]+/delete', [ParticipantController::class, 'destroy']);
}, [new RoleMiddleware('organisateur', 'responsable', 'administrateur')]);

Flight::group('/admin', function (Router $router) {
    $router->get('/users', [AdminController::class, 'listUsers']);
    $router->get('/journal', [AdminController::class, 'journal']);
    $router->post('/users/@id:[0-9]+/role', [AdminController::class, 'updateUserRole']);
    $router->post('/users/@id:[0-9]+/disable', [AdminController::class, 'disableUser']);

    $router->get('/categories', [CategoryController::class, 'index']);
    $router->post('/categories', [CategoryController::class, 'store']);
    $router->post('/categories/@id:[0-9]+', [CategoryController::class, 'update']);
    $router->post('/categories/@id:[0-9]+/delete', [CategoryController::class, 'destroy']);
}, [new RoleMiddleware('administrateur')]);