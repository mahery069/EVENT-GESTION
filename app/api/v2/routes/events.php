<?php

// API v2 - Events
$router->group('/api/v2/events', function($router) {
    $router->get('', [app\api\v2\controllers\EventControllerV2::class, 'index']);
    $router->get('/@id', [app\api\v2\controllers\EventControllerV2::class, 'show']);
    $router->post('', [app\api\v2\controllers\EventControllerV2::class, 'store']);
    $router->put('/@id', [app\api\v2\controllers\EventControllerV2::class, 'update']);
    $router->delete('/@id', [app\api\v2\controllers\EventControllerV2::class, 'delete']);
});
