<?php

// API v1 - Events
$router->group('/api/v1/events', function($router) {
    $router->get('', [app\api\v1\controllers\EventControllerV1::class, 'index']);
    $router->get('/@id', [app\api\v1\controllers\EventControllerV1::class, 'show']);
    $router->post('', [app\api\v1\controllers\EventControllerV1::class, 'store']);
    $router->put('/@id', [app\api\v1\controllers\EventControllerV1::class, 'update']);
    $router->delete('/@id', [app\api\v1\controllers\EventControllerV1::class, 'delete']);
});
