<?php

use app\controllers\AuthController;
use app\helpers\PageRenderer;

// Routes des comptes (connexion, inscription, profil, administration)

// Accueil temporaire : à remplacer par la vraie page d'accueil (étape 27)
Flight::route('GET /', function () {
    PageRenderer::render('home', ['title' => 'Accueil']);
});

Flight::route('GET /register',  [AuthController::class, 'showRegister']);
Flight::route('POST /register', [AuthController::class, 'register']);

Flight::route('GET /login',  [AuthController::class, 'showLogin']);
Flight::route('POST /login', [AuthController::class, 'login']);

Flight::route('POST /logout', [AuthController::class, 'logout']);

Flight::route('GET /forgot-password',  [AuthController::class, 'showForgot']);
Flight::route('POST /forgot-password', [AuthController::class, 'forgot']);

Flight::route('GET /reset-password/@token',  [AuthController::class, 'showReset']);
Flight::route('POST /reset-password/@token', [AuthController::class, 'reset']);




Flight::route('GET /debug-session', function () {
    header('Content-Type: text/plain; charset=utf-8');
    \app\helpers\Csrf::csrfToken();
    var_dump([
        'session_active' => session_status() === PHP_SESSION_ACTIVE,
        'session_id'     => session_id(),
        'save_path'      => session_save_path(),
        'writable'       => is_writable(session_save_path() ?: sys_get_temp_dir()),
        'session'        => $_SESSION ?? null,
        'cookies'        => $_COOKIE,
    ]);
});