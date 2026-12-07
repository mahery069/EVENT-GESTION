<?php

use app\controllers\AuthController;

// Routes des comptes (connexion, inscription, profil, administration)

// Accueil temporaire : à remplacer par la vraie page d'accueil (étape 27)
Flight::route('GET /', function () {
    Flight::renderPage('home', ['title' => 'Accueil']);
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