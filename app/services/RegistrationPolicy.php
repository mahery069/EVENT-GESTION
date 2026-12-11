<?php

namespace app\services;

/**
 * Policy pour valider les transitions de statut des inscriptions
 * Logique métier pure, sans dépendance BDD - testable unitairement
 */
class RegistrationPolicy
{
    // Rôles qui ont les droits organisateur+
    private const ORGANISATEUR_PLUS_ROLES = ['organisateur', 'responsable', 'administrateur'];

    // Rôle spécial pour les actions système (ex: paiement automatique)
    private const SYSTEM_ROLE = 'system';

    /**
     * Vérifie si une transition de statut est autorisée
     *
     * @param string $oldStatus Statut actuel (en_attente, confirmee, annulee)
     * @param string $newStatus Statut visé
     * @param string $userRole Rôle de l'utilisateur qui fait l'action (participant, organisateur, responsable, administrateur, system)
     * @param bool $isOwner True si l'utilisateur est le participant propriétaire de l'inscription
     * @return bool True si la transition est autorisée
     */
    public static function canTransition(string $oldStatus, string $newStatus, string $userRole, bool $isOwner = false): bool
    {
        // Aucun changement nécessaire
        if ($oldStatus === $newStatus) {
            return true;
        }

        // Statut final : aucune transition sortante possible
        if ($oldStatus === 'annulee') {
            return false;
        }

        // Matrice des transitions autorisées
        // Format: [oldStatus][newStatus] => callable(userRole, isOwner) => bool
        $rules = [
            'en_attente' => [
                'confirmee' => fn(string $role, bool $owner) => $role === self::SYSTEM_ROLE || in_array($role, self::ORGANISATEUR_PLUS_ROLES, true),
                'annulee'   => fn(string $role, bool $owner) => $owner || in_array($role, self::ORGANISATEUR_PLUS_ROLES, true),
            ],
            'confirmee' => [
                'annulee' => fn(string $role, bool $owner) => in_array($role, self::ORGANISATEUR_PLUS_ROLES, true),
            ],
            'annulee' => [
                // Aucune transition sortante
            ],
        ];

        // Vérifier si la transition existe dans les règles
        if (!isset($rules[$oldStatus][$newStatus])) {
            return false;
        }

        // Exécuter la règle correspondante
        return $rules[$oldStatus][$newStatus]($userRole, $isOwner);
    }

    /**
     * Retourne la liste des statuts possibles depuis un statut donné pour un rôle/propriétaire
     * Utile pour l'affichage des actions disponibles dans l'UI
     *
     * @param string $currentStatus
     * @param string $userRole
     * @param bool $isOwner
     * @return array Liste des statuts cibles autorisés
     */
    public static function getAllowedTransitions(string $currentStatus, string $userRole, bool $isOwner = false): array
    {
        $allStatuses = ['en_attente', 'confirmee', 'annulee'];
        $allowed = [];

        foreach ($allStatuses as $targetStatus) {
            if (self::canTransition($currentStatus, $targetStatus, $userRole, $isOwner)) {
                $allowed[] = $targetStatus;
            }
        }

        return $allowed;
    }

    /**
     * Vérifie si un rôle a les droits organisateur+
     */
    public static function isOrganisateurPlus(string $role): bool
    {
        return in_array($role, self::ORGANISATEUR_PLUS_ROLES, true);
    }

    /**
     * Rôle système pour les actions automatiques
     */
    public static function getSystemRole(): string
    {
        return self::SYSTEM_ROLE;
    }
}