<?php

namespace app\services;

use app\helpers\Session;
use Flight;
use JsonException;

class AuditService
{
    /**
     * Enregistre l'auteur, l'action, l'entité et les détails utiles d'une opération.
     *
     * @throws JsonException Si les détails ne peuvent pas être sérialisés.
     */
    public static function logAction(
        string $action,
        string $entity,
        ?int $entityId = null,
        array|string|null $details = null
    ): void {
        $user = Session::currentUser();
        $encodedDetails = $details === null
            ? null
            : (\is_string($details)
                ? $details
                : json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        Flight::db()->prepare(
            'INSERT INTO audit_logs (user_id, action, entite, entite_id, details, adresse_ip)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $user['id'] ?? null,
            $action,
            $entity,
            $entityId,
            $encodedDetails,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }
}
