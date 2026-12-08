<?php

namespace app\services;

use Flight;
use PDO;

/**
 * Propriete des donnees : qui peut agir sur quel enregistrement.
 * $user = Session::currentUser() ; $event et $registration : un identifiant ou une ligne de la base.
 */
class PolicyService
{
    /** Modifier, annuler ou supprimer un evenement : l'administrateur (tous) ou l'organisateur (les siens). */
    public static function canManageEvent(?array $user, int|array $event): bool
    {
        if (!$user) {
            return false;
        }
        if ($user['role'] === 'administrateur') {
            return true;
        }
        if ($user['role'] !== 'organisateur') {
            return false;
        }

        $organizerId = is_array($event) ? ($event['organizer_id'] ?? null) : self::organizerOf($event);
        return $organizerId !== null && (int) $organizerId === (int) $user['id'];
    }

    /**
     * Voir une inscription : l'administrateur, l'organisateur de l'evenement concerne,
     * ou le participant à qui elle appartient. Le responsable n'a que le tableau de bord global.
     */
    public static function canViewRegistration(?array $user, int|array $registration): bool
    {
        if (!$user) {
            return false;
        }
        if ($user['role'] === 'administrateur') {
            return true;
        }

        $row = is_array($registration) && isset($registration['participant_id'], $registration['event_id'])
            ? $registration
            : self::findRegistration(is_array($registration) ? (int) ($registration['id'] ?? 0) : $registration);
        if (!$row) {
            return false;
        }

        if ($user['role'] === 'participant') {
            return self::participantUserId((int) $row['participant_id']) === (int) $user['id'];
        }
        if ($user['role'] === 'organisateur') {
            return self::organizerOf((int) $row['event_id']) === (int) $user['id'];
        }
        return false;
    }

    private static function organizerOf(int $eventId): ?int
    {
        $stmt = Flight::db()->prepare('SELECT organizer_id FROM events WHERE id = ?');
        $stmt->execute([$eventId]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    private static function findRegistration(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, participant_id, event_id FROM registrations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private static function participantUserId(int $participantId): ?int
    {
        $stmt = Flight::db()->prepare('SELECT user_id FROM participants WHERE id = ?');
        $stmt->execute([$participantId]);
        $id = $stmt->fetchColumn();
        return ($id === false || $id === null) ? null : (int) $id;
    }
}