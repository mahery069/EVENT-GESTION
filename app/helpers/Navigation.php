<?php

namespace app\helpers;

class Navigation
{
    /**
     * Liens autorises selon le role : [libelle, adresse].
   
     */
    private static function links(?string $role): array
    {
        $links = [['Accueil', '/'], ['Evenements', '/events']];

        switch ($role) {
            case 'participant':
                $links[] = ['Mes inscriptions', '/registrations'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'organisateur':
                $links[] = ['Creer un evenement', '/events/create'];
                $links[] = ['Participants', '/participants'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'responsable':
                $links[] = ['Participants', '/participants'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'administrateur':
                $links[] = ['Creer un evenement', '/events/create'];
                $links[] = ['Participants', '/participants'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Categories', '/admin/categories'];
                $links[] = ['Comptes', '/admin/users'];
                $links[] = ['Mon profil', '/profile'];
                break;
        }

        return $links;
    }

    /** Menu principal. Le visiteur voit Connexion et Inscription, l'utilisateur connecte son nom et la deconnexion. */
    public static function renderMenu(): string
    {
        $user = Session::currentUser();
        $html = '<nav aria-label="Menu principal"><ul>';

        foreach (self::links($user['role'] ?? null) as [$label, $url]) {
            $html .= '<li><a href="' . e($url) . '">' . e($label) . '</a></li>';
        }

        if ($user) {
            $html .= '<li>' . e($user['nom']) . ' (' . e($user['role']) . ')</li>'
                . '<li><form method="post" action="/logout">' . Csrf::field()
                . '<button type="submit">Se deconnecter</button></form></li>';
        } else {
            $html .= '<li><a href="/login">Se connecter</a></li><li><a href="/register">S inscrire</a></li>';
        }

        return $html . '</ul></nav>';
    }

    /**
     * Fil d'Ariane. $crumbs : [['label' => 'evenements', 'url' => '/events'], ['label' => 'Detail']]
     * Le dernier element (sans url) est la page courante. « Accueil » est ajoute automatiquement.
     */
    public static function renderBreadcrumb(array $crumbs): string
    {
        if (!$crumbs) {
            return '';
        }

        $html = '<nav aria-label="Fil d\'Ariane"><ol><li><a href="/">Accueil</a></li>';
        $last = count($crumbs) - 1;
        foreach ($crumbs as $i => $crumb) {
            if ($i === $last || empty($crumb['url'])) {
                $html .= '<li aria-current="page">' . e($crumb['label']) . '</li>';
            } else {
                $html .= '<li><a href="' . e($crumb['url']) . '">' . e($crumb['label']) . '</a></li>';
            }
        }
        return $html . '</ol></nav>';
    }
}