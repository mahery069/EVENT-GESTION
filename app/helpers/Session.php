<?php

namespace app\helpers;

class Session
{
    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    /** Retourne ['id', 'nom', 'role'] ou null si personne n'est connecte. */
    public static function currentUser(): ?array
    {
        if (!self::isLoggedIn()) {
            return null;
        }
        return [
            'id'   => (int) $_SESSION['user_id'],
            'nom'  => $_SESSION['nom'] ?? '',
            'role' => $_SESSION['role'] ?? '',
        ];
    }

    /** Vrai si l'utilisateur connecte a l'un des roles donnes. */
    public static function hasRole(string ...$roles): bool
    {
        return self::isLoggedIn() && in_array($_SESSION['role'] ?? '', $roles, true);
    }
}