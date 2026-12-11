<?php

use flight\Engine;

Flight::map('notFound', function() use ($app) {
    Flight::response()->status(404);
    Flight::render('errors/404', ['title' => 'Page introuvable']);
});
