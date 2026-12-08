<?php

use flight\Engine;

/** 
 * @var Engine $app 
 */

Flight::map('notFound', function() use ($app) {
    Flight::response()->status(404);
    Flight::render('errors/404', ['title' => 'Page introuvable']);
});
