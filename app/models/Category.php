<?php

namespace app\models;

use PDO;
use PDOException;

/**
 * Modele Category : acces aux donnees des categories.
 * Regle metier : une categorie utilisee par un evenement ne peut pas
 * etre supprimee (delete() retourne false dans ce cas).
 */
class Category
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Categories avec le nombre d'evenements lies, triees par nom. */
    public function allWithEventCounts(): array
    {
        return $this->db->query(
            'SELECT c.id, c.nom, COUNT(e.id) AS evenements
             FROM categories c
             LEFT JOIN events e ON e.category_id = c.id
             GROUP BY c.id, c.nom
             ORDER BY c.nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    /** @throws PDOException si le nom est deja pris (contrainte UNIQUE) */
    public function create(string $nom): int
    {
        $this->db->prepare('INSERT INTO categories (nom) VALUES (?)')->execute([$nom]);
        return (int) $this->db->lastInsertId();
    }

    /** @throws PDOException si le nom est deja pris (contrainte UNIQUE) */
    public function update(int $id, string $nom): void
    {
        $this->db->prepare('UPDATE categories SET nom = ? WHERE id = ?')->execute([$nom, $id]);
    }

    public function countEvents(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM events WHERE category_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Supprime la categorie si aucun evenement ne l'utilise.
     * Retourne false si elle est encore referencee (regle metier).
     */
    public function delete(int $id): bool
    {
        if ($this->countEvents($id) > 0) {
            return false;
        }
        $this->db->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        return true;
    }
}
