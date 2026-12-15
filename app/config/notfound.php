<?php

use flight\Engine;

Flight::map('notFound', function() use ($app) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';

    // Les URL de l'API renvoient toujours du JSON, jamais la page HTML 404
    if (str_starts_with($uri, '/api')) {
        Flight::response()->status(404);
        if (str_starts_with($uri, '/api/v2')) {
            Flight::json([
                'erreur' => [
                    'code'    => 'NOT_FOUND',
                    'message' => 'Route API introuvable',
                    'champs'  => [],
                ],
            ], 404, true, 'utf-8', JSON_PRETTY_PRINT);
            return;
        }
        Flight::json(['erreur' => 'Route API introuvable'], 404, true, 'utf-8', JSON_PRETTY_PRINT);
        return;
    }

    Flight::response()->status(404);
    Flight::render('errors/404', ['title' => 'Page introuvable']);
});
