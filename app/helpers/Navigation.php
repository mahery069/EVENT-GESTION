<?php

namespace app\helpers;

class Navigation
{
    /** Liens autorises selon le role : [cle de traduction, adresse]. */
    private static function links(?string $role): array
    {
        $links = [['nav.home', '/'], ['nav.events', '/events']];

        switch ($role) {
            case 'participant':
                $links[] = ['nav.my_registrations', '/my-registrations'];
                $links[] = ['nav.my_profile', '/profile'];
                break;
            case 'organisateur':
                $links[] = ['nav.create_event', '/events/create'];
                $links[] = ['nav.participants', '/participants'];
                $links[] = ['nav.registrations', '/registrations'];
                $links[] = ['nav.trash', '/trash'];
                $links[] = ['nav.dashboard', '/dashboard'];
                $links[] = ['nav.my_profile', '/profile'];
                break;
            case 'responsable':
                $links[] = ['nav.participants', '/participants'];
                $links[] = ['nav.registrations', '/registrations'];
                $links[] = ['nav.trash', '/trash'];
                $links[] = ['nav.dashboard', '/dashboard'];
                $links[] = ['nav.my_profile', '/profile'];
                break;
            case 'administrateur':
                $links[] = ['nav.create_event', '/events/create'];
                $links[] = ['nav.participants', '/participants'];
                $links[] = ['nav.registrations', '/registrations'];
                $links[] = ['nav.trash', '/trash'];
                $links[] = ['nav.dashboard', '/dashboard'];
                $links[] = ['nav.categories', '/admin/categories'];
                $links[] = ['nav.users', '/admin/users'];
                $links[] = ['nav.journal', '/admin/journal'];
                $links[] = ['nav.my_profile', '/profile'];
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
            $html .= '<li><a href="' . e($url) . '" class="btn btn-outline">' . e(Lang::t($label)) . '</a></li>';
        }

        if ($user) {
            $html .= '<li class="user-info" style="display: flex; align-items: center; gap: var(--espace-s);">'
                . '<span>' . e($user['nom']) . '</span>'
                . '<span class="badge badge-info" style="font-size: 0.75rem;">' . e(ucfirst($user['role'])) . '</span>'
                . '</li>'
                . '<li><form method="post" action="/logout" style="display: inline;">' . Csrf::field()
                . '<button type="submit" class="btn btn-outline">' . e(Lang::t('nav.logout')) . '</button></form></li>';
        } else {
            $html .= '<li><a href="/login" class="btn btn-connexion">' . e(Lang::t('nav.login')) . '</a></li><li><a href="/register" class="btn btn-primary">' . e(Lang::t('nav.register')) . '</a></li>';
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

        $html = '<nav aria-label="Fil d\'Ariane" class="breadcrumb"><ol style="display: flex; gap: var(--espace-s); list-style: none; margin: 0; padding: 0;"><li><a href="/">' . e(Lang::t('nav.home')) . '</a></li>';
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