<?php

namespace app\repositories;

use PDO;

class EventRepository
{
    private PDO $db;
    
    // Liste blanche des colonnes autorisées pour le tri
    private const ALLOWED_SORT_COLUMNS = ['titre', 'date_debut', 'prix', 'capacite', 'statut'];
    
    // Liste des statuts valides
    private const VALID_STATUSES = ['brouillon', 'publie', 'annule'];
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    /**
     * Récupère les événements paginés avec filtres et recherche
     */
    public function findPaginated(array $filters = [], int $page = 1, int $perPage = 10, string $sortBy = 'date_debut', string $sortOrder = 'ASC'): array
    {
        // Validation du tri
        $sortBy = in_array($sortBy, self::ALLOWED_SORT_COLUMNS) ? $sortBy : 'date_debut';
        $sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';
        
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT e.*, c.nom as category_nom, u.email as organizer_email 
                FROM events e 
                LEFT JOIN categories c ON e.category_id = c.id 
                LEFT JOIN users u ON e.organizer_id = u.id 
                WHERE e.deleted_at IS NULL";
        
        $params = [];
        
        // Filtre de recherche
        if (!empty($filters['search'])) {
            $sql .= " AND (e.titre LIKE :search OR e.description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        // Filtre par catégorie
        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = :category_id";
            $params[':category_id'] = (int) $filters['category_id'];
        }
        
        // Filtre par statut
        if (!empty($filters['statut']) && in_array($filters['statut'], self::VALID_STATUSES)) {
            $sql .= " AND e.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        // Filtre par période (date début)
        if (!empty($filters['date_from'])) {
            $sql .= " AND e.date_debut >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND e.date_debut <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        // Tri et pagination
        $sql .= " ORDER BY e.$sortBy $sortOrder LIMIT :limit OFFSET :offset";
        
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
     * Compte le nombre total d'événements avec les mêmes filtres
     */
    public function countFiltered(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM events e WHERE e.deleted_at IS NULL";
        
        $params = [];
        
        // Même logique de filtres que findPaginated
        if (!empty($filters['search'])) {
            $sql .= " AND (e.titre LIKE :search OR e.description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = :category_id";
            $params[':category_id'] = (int) $filters['category_id'];
        }
        
        if (!empty($filters['statut']) && in_array($filters['statut'], self::VALID_STATUSES)) {
            $sql .= " AND e.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND e.date_debut >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND e.date_debut <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    /**
     * Récupère un événement avec ses relations (catégorie, organisateur, nombre d'inscrits)
     * Évite le problème N+1 avec une seule requête avec jointures
     */
    public function findWithRelations(int $id): ?array
    {
        $sql = "SELECT e.*, c.nom as category_nom, u.email as organizer_email,
                (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.statut != 'annulee') as inscrits_count
                FROM events e 
                LEFT JOIN categories c ON e.category_id = c.id 
                LEFT JOIN users u ON e.organizer_id = u.id 
                WHERE e.id = :id AND e.deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: null;
    }
    
    /**
     * Récupère un événement par ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM events WHERE id = :id AND deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: null;
    }
    
    /**
     * Récupère toutes les catégories
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT * FROM categories ORDER BY nom";
        $stmt = $this->db->query($sql);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
