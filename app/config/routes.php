<?php

use app\controllers\AuthController;
use app\controllers\HomeController;
use app\controllers\ProfileController;
use app\middlewares\AuthMiddleware;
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

Flight::group('/profile', function (Router $router) {
    $router->get('', [ProfileController::class, 'showProfile']);
    $router->post('', [ProfileController::class, 'updateProfile']);
    $router->post('/password', [ProfileController::class, 'changePassword']);
}, [AuthMiddleware::class]);