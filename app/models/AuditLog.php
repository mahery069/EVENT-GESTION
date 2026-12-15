<?php

namespace app\models;

use PDO;

/**
 * Modele AuditLog : lecture du journal des actions sensibles.
 * L'ecriture reste centralisee dans app\services\AuditService.
 */
class AuditLog
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Entrees du journal avec filtres et pagination.
     * Filtres acceptes : action, user_id, date_from, date_to.
     * Retourne ['entries' => [...], 'total' => int]
     */
    public function search(array $filters, int $page, int $perPage): array
    {
        $where  = '1=1';
        $params = [];
        if (!empty($filters['action'])) {
            $where .= ' AND a.action = ?';
            $params[] = $filters['action'];
        }
        if (!empty($filters['user_id'])) {
            $where .= ' AND a.user_id = ?';
            $params[] = (int) $filters['user_id'];
        }
        if (!empty($filters['date_from'])) {
            $where .= " AND date(a.date_creation) >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where .= " AND date(a.date_creation) <= ?";
            $params[] = $filters['date_to'];
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM audit_logs a WHERE $where");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $sql = "SELECT a.*, u.nom AS user_nom, u.email AS user_email
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE $where
                ORDER BY a.date_creation DESC, a.id DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $i = 1;
        foreach ($params as $value) {
            $stmt->bindValue($i++, $value);
        }
        $stmt->bindValue($i++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($i++, max(0, ($page - 1) * $perPage), PDO::PARAM_INT);
        $stmt->execute();

        return ['entries' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total];
    }

    /** Actions distinctes presentes dans le journal (pour le filtre). */
    public function distinctActions(): array
    {
        return $this->db->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Utilisateurs pour le filtre par utilisateur. */
    public function allUsers(): array
    {
        return $this->db->query('SELECT id, nom FROM users ORDER BY nom')
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}
