<?php

// API v1 - Events
$router->group('/api/v1/events', function($router) {
    $router->get('', [app\controllers\EventControllerV1::class, 'index']);
    $router->get('/@id', [app\controllers\EventControllerV1::class, 'show']);
});
