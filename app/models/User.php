<?php

namespace app\models;

use PDO;

/**
 * Modele User : acces aux donnees des comptes.
 * Les regles metier (dernier administrateur, auto-modification)
 * sont gerees par app\services\UserService.
 */
class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nom, email, role, actif, date_creation FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT id, nom, email, role, actif, date_creation FROM users ORDER BY id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateRole(int $id, string $role): void
    {
        $this->db->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
    }

    public function disable(int $id): void
    {
        $this->db->prepare('UPDATE users SET actif = 0 WHERE id = ?')->execute([$id]);
    }

    public function countActiveAdministrators(): int
    {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM users WHERE role = 'administrateur' AND actif = 1"
        )->fetchColumn();
    }

    /** Vrai si ce compte est un administrateur actif. */
    public function isActiveAdministrator(array $user): bool
    {
        return ($user['role'] ?? '') === 'administrateur' && (int) ($user['actif'] ?? 0) === 1;
    }
}
