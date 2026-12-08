<?php

namespace app\controllers;

use app\helpers\Session;
use Flight;

class HomeController
{
    /** Page d'accueil publique : presentation, prochains evenements, liens de connexion et d'inscription. */
    public function home(): void
    {
        $stmt = Flight::db()->prepare(
            "SELECT e.id, e.titre, e.date_debut, e.lieu, e.prix, c.nom AS categorie
             FROM events e
             JOIN categories c ON c.id = e.category_id
             WHERE e.statut = 'publie' AND e.deleted_at IS NULL AND e.date_debut >= datetime('now', 'localtime')
             ORDER BY e.date_debut ASC
             LIMIT 5"
        );
        $stmt->execute();

        $this->render('home', [
            'title'      => 'Accueil',
            'evenements' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'user'       => Session::currentUser(),
        ]);
    }

    /** Si ton projet a deja un rendu avec gabarit PageRenderer, remplace ces deux lignes par ton appel. */
    private function render(string $view, array $data): void
    {
        Flight::render($view, $data, 'content');
        Flight::render('layout', ['title' => $data['title'] ?? 'EventManager']);
    }
}