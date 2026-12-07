<?php

// Routes des comptes (connexion, inscription, profil, administration)

// Route de test temporaire : à remplacer par l'accueil (étape 27)
Flight::route('GET /', function () {
    Flight::renderPage('home', ['title' => 'Accueil']);
});