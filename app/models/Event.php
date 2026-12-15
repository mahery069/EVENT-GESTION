<?php

namespace app\models;

use PDO;

class Event
{
    private PDO $db;
    
    private const ALLOWED_SORT_COLUMNS = ['titre', 'date_debut', 'prix', 'capacite', 'statut'];
    private const VALID_STATUSES = ['brouillon', 'publie', 'annule'];
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    /**
     * Filtres optionnels (dont « statut »), limite par page et décalage explicite.
     * Les anciens appels conservent leur pagination page/perPage par défaut.
     */
    public function findPaginated(array $filters = [], int $page = 1, int $perPage = 10, string $sortBy = 'date_debut', string $sortOrder = 'ASC', ?int $decalage = null): array
    {
        $sortBy = in_array($sortBy, self::ALLOWED_SORT_COLUMNS) ? $sortBy : 'date_debut';
        $sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';
        $offset = $decalage === null ? ($page - 1) * $perPage : max(0, $decalage);
        
        $sql = "SELECT e.*, c.nom as category_nom, u.email as organizer_email 
                FROM events e 
                LEFT JOIN categories c ON e.category_id = c.id 
                LEFT JOIN users u ON e.organizer_id = u.id 
                WHERE e.deleted_at IS NULL";
        
        $params = [];
        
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

        // Filtre low-capacity : événements avec ≤20% places restantes (≥80% remplis)
        if (!empty($filters['filter']) && $filters['filter'] === 'low-capacity') {
            $sql .= " AND e.capacite > 0
                      AND e.statut = 'publie'
                      AND (
                          SELECT COUNT(*) FROM registrations r
                          WHERE r.event_id = e.id AND r.statut != 'annulee'
                      ) * 100.0 / e.capacite >= 80";
        }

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
    
    public function countFiltered(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM events e WHERE e.deleted_at IS NULL";
        $params = [];
        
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

        // Filtre low-capacity : événements avec ≤20% places restantes (≥80% remplis)
        if (!empty($filters['filter']) && $filters['filter'] === 'low-capacity') {
            $sql .= " AND e.capacite > 0
                      AND e.statut = 'publie'
                      AND (
                          SELECT COUNT(*) FROM registrations r
                          WHERE r.event_id = e.id AND r.statut != 'annulee'
                      ) * 100.0 / e.capacite >= 80";
        }

        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Compte les événements correspondant aux mêmes filtres que findPaginated().
     * Le filtre facultatif « statut » est transmis dans le tableau de filtres.
     */
    public function compter(array $filters = []): int
    {
        return $this->countFiltered($filters);
    }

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
    
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM events WHERE id = :id AND deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: null;
    }
    
    public function getAllCategories(): array
    {
        $sql = "SELECT * FROM categories ORDER BY nom";
        $stmt = $this->db->query($sql);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function create(array $data): int
    {
        $sql = "INSERT INTO events (titre, description, date_debut, lieu, capacite, prix, statut, category_id, organizer_id) 
                VALUES (:titre, :description, :date_debut, :lieu, :capacite, :prix, :statut, :category_id, :organizer_id)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'] ?? null,
            ':date_debut' => $data['date_debut'],
            ':lieu' => $data['lieu'] ?? null,
            ':capacite' => $data['capacite'],
            ':prix' => $data['prix'],
            ':statut' => $data['statut'] ?? 'brouillon',
            ':category_id' => $data['category_id'],
            ':organizer_id' => $data['organizer_id'],
        ]);
        
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE events SET 
                titre = :titre, 
                description = :description, 
                date_debut = :date_debut, 
                lieu = :lieu, 
                capacite = :capacite, 
                prix = :prix, 
                statut = :statut, 
                category_id = :category_id 
                WHERE id = :id AND deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'] ?? null,
            ':date_debut' => $data['date_debut'],
            ':lieu' => $data['lieu'] ?? null,
            ':capacite' => $data['capacite'],
            ':prix' => $data['prix'],
            ':statut' => $data['statut'],
            ':category_id' => $data['category_id'],
            ':id' => $id,
        ]);
    }
    
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE events SET deleted_at = datetime('now'), statut = 'annule' WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Evenements publies a venir, pour la page d'accueil. */
    public function upcoming(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.id, e.titre, e.date_debut, e.lieu, e.prix, c.nom AS categorie
             FROM events e
             JOIN categories c ON c.id = e.category_id
             WHERE e.statut = 'publie' AND e.deleted_at IS NULL AND e.date_debut >= datetime('now', 'localtime')
             ORDER BY e.date_debut ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Validation partagée des données d'un événement
     * Utilisable par l'API, le formulaire web, les tests, etc.
     *
     * @param array $data Données à valider
     * @param PDO|null $db Connexion BDD optionnelle (pour vérifier catégorie)
     * @return array Erreurs de validation (vide si valide)
     */
    public static function valider(array $data, ?PDO $db = null): array
    {
        $errors = [];

        // Titre requis
        if (empty($data['titre'])) {
            $errors['titre'] = 'Le titre est requis';
        } elseif (strlen($data['titre']) < 3) {
            $errors['titre'] = 'Le titre doit contenir au moins 3 caractères';
        }

        // Date future requise
        if (empty($data['date_debut'])) {
            $errors['date_debut'] = 'La date est requise';
        } elseif (strtotime($data['date_debut']) < time()) {
            $errors['date_debut'] = 'La date doit être dans le futur';
        }

        // Capacité positive
        if (empty($data['capacite'])) {
            $errors['capacite'] = 'La capacité est requise';
        } elseif (!is_numeric($data['capacite']) || (int) $data['capacite'] <= 0) {
            $errors['capacite'] = 'La capacité doit être un nombre positif';
        }

        // Prix positif ou nul
        if (!isset($data['prix']) || $data['prix'] === '') {
            $errors['prix'] = 'Le prix est requis';
        } elseif (!is_numeric($data['prix']) || (float) $data['prix'] < 0) {
            $errors['prix'] = 'Le prix doit être positif ou nul';
        }

        // Catégorie existante (si BDD fournie)
        if ($db !== null && !empty($data['category_id'])) {
            $stmt = $db->prepare("SELECT 1 FROM categories WHERE id = ?");
            $stmt->execute([$data['category_id']]);
            if (!$stmt->fetch()) {
                $errors['category_id'] = 'La catégorie sélectionnée n\'existe pas';
            }
        } elseif (empty($data['category_id'])) {
            $errors['category_id'] = 'La catégorie est requise';
        }

        // Statut valide
        if (!empty($data['statut']) && !in_array($data['statut'], ['brouillon', 'publie', 'annule'])) {
            $errors['statut'] = 'Le statut doit être brouillon, publie ou annule';
        }

        return $errors;
    }
}
