<?php

namespace app\helpers;

class Navigation
{
    /**
     * Liens autorises selon le role : [libelle, adresse].
   
     */
    private static function links(?string $role): array
    {
        $links = [['Accueil', '/'], ['Événements', '/events']];

        switch ($role) {
            case 'participant':
                $links[] = ['Mes inscriptions', '/my-registrations'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'organisateur':
                $links[] = ['Créer un événement', '/events/create'];
                $links[] = ['Participants', '/participants'];
                $links[] = ['Inscriptions', '/registrations'];
                $links[] = ['Corbeille', '/trash'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'responsable':
                $links[] = ['Participants', '/participants'];
                $links[] = ['Inscriptions', '/registrations'];
                $links[] = ['Corbeille', '/trash'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Mon profil', '/profile'];
                break;
            case 'administrateur':
                $links[] = ['Créer un événement', '/events/create'];
                $links[] = ['Participants', '/participants'];
                $links[] = ['Inscriptions', '/registrations'];
                $links[] = ['Corbeille', '/trash'];
                $links[] = ['Tableau de bord', '/dashboard'];
                $links[] = ['Catégories', '/admin/categories'];
                $links[] = ['Comptes', '/admin/users'];
                $links[] = ['Journal', '/admin/journal'];
                $links[] = ['Mon profil', '/profile'];
                break;
        }

        return $links;
    }

    /** Menu principal. Le visiteur voit Connexion et Inscription, l'utilisateur connecte son nom et la deconnexion. */
    public static function renderMenu(): string
    {
        $user = Session::currentUser();
        $html = '<nav aria-label="Menu principal"><ul style="display: flex; gap: var(--espace-m); list-style: none; margin: 0; padding: 0;">';

        foreach (self::links($user['role'] ?? null) as [$label, $url]) {
            $html .= '<li><a href="' . e($url) . '" class="btn btn-outline">' . e($label) . '</a></li>';
        }

        if ($user) {
            $html .= '<li class="user-info" style="display: flex; align-items: center; gap: var(--espace-s);">'
                . '<span>' . e($user['nom']) . '</span>'
                . '<span class="badge badge-info" style="font-size: 0.75rem;">' . e(ucfirst($user['role'])) . '</span>'
                . '</li>'
                . '<li><form method="post" action="/logout" style="display: inline;">' . Csrf::field()
                . '<button type="submit" class="btn btn-outline">Se déconnecter</button></form></li>';
        } else {
            $html .= '<li><a href="/login" class="btn btn-connexion">Connexion</a></li><li><a href="/register" class="btn btn-primary">Inscription</a></li>';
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

        $html = '<nav aria-label="Fil d\'Ariane" class="breadcrumb"><ol style="display: flex; gap: var(--espace-s); list-style: none; margin: 0; padding: 0;"><li><a href="/">Accueil</a></li>';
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