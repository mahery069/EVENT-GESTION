<?php

namespace app\helpers;

class Csrf
{
    /** Un jeton par session, cre au premier appel. */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Verifie le jeton envoye dans le champ cache csrf_token   d'un formulaire POST. */
    public static function verifyCsrf(): bool
    {
        $sent = $_POST['csrf_token'] ?? '';
        return is_string($sent)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $sent);
    }

    /** Compatibilite avec les appels qui passent explicitement le token. */
    public static function verifyToken(string $token): bool
    {
        return $token !== ''
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    /** Champ cache  placer dans chaque formulaire POST. */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::csrfToken() . '">';
    }
}