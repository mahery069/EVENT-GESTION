<?php

namespace app\repositories;

use PDO;

class RegistrationRepository
{
    private PDO $db;
    
    private const VALID_STATUSES = ['en_attente', 'confirmee', 'annulee'];
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    /**
     * Requête paginée par événement ou par participant avec filtres sur le statut
     * Un participant ne voit que les siennes
     */
    public function findPaginated(array $filters = [], int $page = 1, int $perPage = 10, int $participantId = null): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT r.*, e.titre as event_titre, e.date_debut as event_date, e.lieu as event_lieu, e.prix as event_prix, c.nom as category_nom,
                p.email as participant_email
                FROM registrations r
                INNER JOIN events e ON r.event_id = e.id
                INNER JOIN participants p ON r.participant_id = p.id
                LEFT JOIN categories c ON e.category_id = c.id
                WHERE 1=1";
        
        $params = [];
        
        // Filtre par événement
        if (!empty($filters['event_id'])) {
            $sql .= " AND r.event_id = :event_id";
            $params[':event_id'] = (int) $filters['event_id'];
        }
        
        // Filtre par participant (si participantId fourni, ne voit que les siennes)
        if ($participantId !== null) {
            $sql .= " AND r.participant_id = :participant_id";
            $params[':participant_id'] = $participantId;
        }
        
        // Filtre par statut
        if (!empty($filters['statut']) && in_array($filters['statut'], self::VALID_STATUSES)) {
            $sql .= " AND r.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        $sql .= " ORDER BY r.date_creation DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Compter les inscriptions avec les mêmes filtres
     */
    public function countFiltered(array $filters = [], int $participantId = null): int
    {
        $sql = "SELECT COUNT(*) as total FROM registrations r WHERE 1=1";
        $params = [];

        if (!empty($filters['event_id'])) {
            $sql .= " AND r.event_id = :event_id";
            $params[':event_id'] = (int) $filters['event_id'];
        }

        if ($participantId !== null) {
            $sql .= " AND r.participant_id = :participant_id";
            $params[':participant_id'] = $participantId;
        }
        
        if (!empty($filters['statut']) && in_array($filters['statut'], self::VALID_STATUSES)) {
            $sql .= " AND r.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    /**
     * Récupérer une inscription par ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT r.*, e.titre as event_titre, e.date_debut as event_date, e.capacite as event_capacite,
                p.email as participant_email
                FROM registrations r
                INNER JOIN events e ON r.event_id = e.id
                INNER JOIN participants p ON r.participant_id = p.id
                WHERE r.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: null;
    }
    
    /**
     * Récupérer les lignes d'une inscription
     */
    public function getRegistrationLines(int $registrationId): array
    {
        $sql = "SELECT * FROM registration_lines WHERE registration_id = :registration_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':registration_id', $registrationId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Compter les inscriptions pour un événement
     */
    public function countByEvent(int $eventId): int
    {
        $sql = "SELECT COUNT(*) as count FROM registrations WHERE event_id = :event_id AND statut != 'annulee'";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':event_id', $eventId, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }

    /**
     * Récupérer l'historique des changements de statut d'une inscription
     * Ordre chronologique décroissant (plus récent en premier)
     */
    public function getStatusHistory(int $registrationId): array
    {
        $sql = "SELECT h.*, u.nom as user_nom, u.email as user_email
                FROM registration_status_history h
                LEFT JOIN users u ON h.changed_by_user_id = u.id
                WHERE h.registration_id = :registration_id
                ORDER BY h.changed_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':registration_id', $registrationId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
