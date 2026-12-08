<?php

namespace app\services;

use Flight;

class NotificationService
{
    /**
     * Notifie les participants ayant une inscription active à l'événement.
     * Les participants sans compte utilisateur restent enregistrés sans notification.
     */
    public static function notifyParticipants(int $eventId, string $message): int
    {
        $stmt = Flight::db()->prepare(
            "INSERT INTO notifications (user_id, event_id, message)
             SELECT DISTINCT u.id, e.id, ?
             FROM events e
             JOIN registrations r ON r.event_id = e.id AND r.statut != 'annulee'
             JOIN participants p ON p.id = r.participant_id AND p.deleted_at IS NULL
             JOIN users u ON u.id = p.user_id AND u.actif = 1
             WHERE e.id = ?"
        );
        $stmt->execute([$message, $eventId]);

        return $stmt->rowCount();
    }
}
