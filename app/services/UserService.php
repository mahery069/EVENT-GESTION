<?php

namespace app\services;

use app\models\User;
use Flight;
use PDO;

/**
 * Regles metier sur les comptes utilisateurs (roles, activation).
 * L'acces aux donnees passe par le modele User.
 */
class UserService
{
    public const ROLES = ['participant', 'organisateur', 'responsable', 'administrateur'];

    private User $users;

    public function __construct(PDO $db)
    {
        $this->users = new User($db);
    }

    /** Comptes pour la page d'administration. */
    public function listUsers(): array
    {
        return $this->users->all();
    }

    /**
     * Change le role d'un compte.
     * Retourne ['ok' => bool, 'error' => ?string]
     */
    public function changeRole(int $targetId, string $role, int $actorId): array
    {
        if (!\in_array($role, self::ROLES, true)) {
            return ['ok' => false, 'error' => 'Le rôle sélectionné est invalide.'];
        }
        if ($targetId === $actorId) {
            return ['ok' => false, 'error' => 'Vous ne pouvez pas modifier votre propre rôle.'];
        }

        $user = $this->users->find($targetId);
        if ($user === null) {
            return ['ok' => false, 'error' => 'not_found'];
        }

        // Regle : on ne retire pas le role administrateur du dernier admin actif
        if ($this->users->isActiveAdministrator($user)
            && $role !== 'administrateur'
            && $this->users->countActiveAdministrators() <= 1) {
            return ['ok' => false, 'error' => 'Impossible de retirer le dernier compte administrateur actif.'];
        }

        $this->users->updateRole($targetId, $role);
        AuditService::logAction('update', 'user', $targetId, ['field' => 'role', 'from' => $user['role'], 'to' => $role]);

        return ['ok' => true, 'error' => null];
    }

    /**
     * Desactive un compte.
     * Retourne ['ok' => bool, 'error' => ?string, 'already' => bool]
     */
    public function disable(int $targetId, int $actorId): array
    {
        if ($targetId === $actorId) {
            return ['ok' => false, 'error' => 'Vous ne pouvez pas désactiver votre propre compte.'];
        }

        $user = $this->users->find($targetId);
        if ($user === null) {
            return ['ok' => false, 'error' => 'not_found'];
        }
        if ((int) $user['actif'] !== 1) {
            return ['ok' => false, 'error' => null, 'already' => true];
        }
        if ($this->users->isActiveAdministrator($user)
            && $this->users->countActiveAdministrators() <= 1) {
            return ['ok' => false, 'error' => 'Impossible de désactiver le dernier compte administrateur actif.'];
        }

        $this->users->disable($targetId);
        AuditService::logAction('disable', 'user', $targetId, ['field' => 'actif', 'to' => 0]);

        return ['ok' => true, 'error' => null];
    }
}
