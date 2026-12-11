<?php

namespace app\middlewares;

use app\helpers\Flash;
use app\services\AuthService;
use Flight;

/**
 * Bloque les actions sensibles (inscription à un événement, paiement)
 * tant que l'adresse e-mail du compte n'est pas vérifiée.
 * La consultation et la connexion restent libres.
 */
class VerifiedEmailMiddleware
{
    /** Appele par Flight avant la route */
    public function before(array $params): ?bool
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            return null; // AuthMiddleware s'occupe des visiteurs
        }

        if (AuthService::isEmailVerified((int) $userId)) {
            return null;
        }

        Flash::error("Veuillez verifier votre adresse e-mail avant d'effectuer cette action.");
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        Flight::redirect($referer);
        exit;
    }
}
