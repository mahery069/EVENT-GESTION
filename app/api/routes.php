<?php

/**
 * Charge automatiquement toutes les routes de l'API.
 * Chaque ressource a son propre fichier dans app/api/routes/ (ex. participants.php)
 * pour permettre un travail en binome sans conflit Git.
 *
 * @var \flight\net\Router $router
 */

$routesDir = __DIR__ . '/routes';
foreach (glob($routesDir . '/*.php') ?: [] as $file) {
    require $file;
}
