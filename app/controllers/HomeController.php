<?php

namespace app\controllers;

use app\helpers\Session;
use app\models\Event;
use Flight;

class HomeController
{
    /** Page d'accueil publique : presentation, prochains evenements, liens de connexion et d'inscription. */
    public function home(): void
    {
        $evenements = (new Event(Flight::db()))->upcoming(5);

        $this->render('home', [
            'title'      => 'Accueil',
            'evenements' => $evenements,
            'user'       => Session::currentUser(),
        ]);
    }

    private function render(string $view, array $data): void
    {
        Flight::render($view, $data, 'content');
        Flight::render('layout', ['title' => $data['title'] ?? 'EventManager']);
    }
}
