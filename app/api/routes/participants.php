<?php

use app\api\DeprecationMiddleware;
use app\api\v1\ParticipantControllerV1;

/**
 * Routes API — ressource participants (Sedra).
 * v1 = format historique (deprecie), v2 = format enrichi (partie 7, a venir).
 *
 * @var \flight\net\Router $router
 */

$router->group('/api/v1', function ($router) {
    $router->get('/participants', [ParticipantControllerV1::class, 'index']);
    $router->get('/participants/@id:[0-9]+', [ParticipantControllerV1::class, 'show']);
    $router->post('/participants', [ParticipantControllerV1::class, 'store']);
    $router->put('/participants/@id:[0-9]+', [ParticipantControllerV1::class, 'update']);
    $router->delete('/participants/@id:[0-9]+', [ParticipantControllerV1::class, 'destroy']);
}, [new DeprecationMiddleware('Sat, 01 Jul 2027 00:00:00 GMT', '/api/v2/participants')]);
