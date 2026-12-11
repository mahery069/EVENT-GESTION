<?php

use app\controllers\AuthController;
use app\controllers\HomeController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\helpers\PageRenderer;
use flight\net\Router;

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

Flight::route('GET /verify-email/@token', [AuthController::class, 'verifyEmail']);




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

/*
 * Les groupes ci-dessous s'activent tout seuls dès que leur contrôleur existe
 * (class_exists) : pas d'erreur tant que ProfileController, etc. ne sont pas écrits.
 */

/* ---------- Profil : toute personne connectée ---------- */
if (class_exists(\app\controllers\ProfileController::class)) {
    Flight::group('/profile', function (Router $router) {
        $router->get('',           [\app\controllers\ProfileController::class, 'showProfile']);
        $router->post('',          [\app\controllers\ProfileController::class, 'updateProfile']);
        $router->post('/password', [\app\controllers\ProfileController::class, 'changePassword']);
        $router->post('/resend-verification', [AuthController::class, 'resendVerification']);
    }, [AuthMiddleware::class]);
}

/* ---------- Participants : organisateur, responsable, administrateur ---------- */
if (class_exists(\app\controllers\ParticipantController::class)) {
    Flight::group('/participants', function (Router $router) {
        $c = \app\controllers\ParticipantController::class;
        $router->get('',                    [$c, 'index']);
        $router->get('/create',             [$c, 'create']);
        $router->post('',                   [$c, 'store']);
        $router->get('/@id:[0-9]+',         [$c, 'show']);
        $router->get('/@id:[0-9]+/edit',    [$c, 'edit']);
        $router->post('/@id:[0-9]+',        [$c, 'update']);
        $router->get('/@id:[0-9]+/delete',  [$c, 'confirmDelete']);
        $router->post('/@id:[0-9]+/delete', [$c, 'destroy']);
    }, [new RoleMiddleware('organisateur', 'responsable', 'administrateur')]);
}

/* ---------- Administration : administrateur uniquement ---------- */
Flight::group('/admin', function (Router $router) {
    if (class_exists(\app\controllers\AdminController::class)) {
        $c = \app\controllers\AdminController::class;
        $router->get('/users',                     [$c, 'listUsers']);
        $router->post('/users/@id:[0-9]+/role',    [$c, 'updateUserRole']);
        $router->post('/users/@id:[0-9]+/disable', [$c, 'disableUser']);
    }
    if (class_exists(\app\controllers\CategoryController::class)) {
        $c = \app\controllers\CategoryController::class;
        $router->get('/categories',                    [$c, 'index']);
        $router->post('/categories',                   [$c, 'store']);
        $router->post('/categories/@id:[0-9]+',        [$c, 'update']);
        $router->post('/categories/@id:[0-9]+/delete', [$c, 'destroy']);
    }
}, [new RoleMiddleware('administrateur')]);