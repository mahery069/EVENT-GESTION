<?php

namespace app\repositories;

use PDO;

class StatsRepository
{
    private PDO $db;
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    /**
     * Compter les événements à venir
     */
    public function countUpcomingEvents(?string $dateFrom = null, ?string $dateTo = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM events WHERE statut = 'publie' AND deleted_at IS NULL AND date_debut >= date('now')";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND date_debut >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND date_debut <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    /**
     * Compter les inscriptions
     */
    public function countRegistrations(?string $dateFrom = null, ?string $dateTo = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM registrations WHERE statut != 'annulee'";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND date_creation >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND date_creation <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    /**
     * Calculer le taux de remplissage moyen des événements
     */
    public function fillRate(?string $dateFrom = null, ?string $dateTo = null): float
    {
        $sql = "SELECT AVG(
                    CASE 
                        WHEN capacite > 0 THEN 
                            (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.statut != 'annulee') * 100.0 / capacite 
                        ELSE 0 
                    END
                ) as rate
                FROM events e 
                WHERE e.statut = 'publie' AND e.deleted_at IS NULL";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND e.date_debut >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND e.date_debut <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return (float) ($stmt->fetch(PDO::FETCH_ASSOC)['rate'] ?? 0);
    }
    
    /**
     * Somme des montants encaissés (payés)
     */
    public function sumPaidPayments(?string $dateFrom = null, ?string $dateTo = null): float
    {
        $sql = "SELECT COALESCE(SUM(p.montant), 0) as total 
                FROM payments p 
                INNER JOIN registrations r ON p.registration_id = r.id 
                WHERE p.statut = 'valide'";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND p.date_paiement >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND p.date_paiement <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return (float) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    /**
     * Somme des montants en attente de paiement
     */
    public function sumPendingPayments(?string $dateFrom = null, ?string $dateTo = null): float
    {
        $sql = "SELECT COALESCE(SUM(r.total) - COALESCE(SUM(p.montant), 0), 0) as pending 
                FROM registrations r 
                LEFT JOIN payments p ON r.id = p.registration_id AND p.statut = 'valide'
                WHERE r.statut != 'annulee'";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND r.date_inscription >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND r.date_inscription <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return (float) max(0, $stmt->fetch(PDO::FETCH_ASSOC)['pending']);
    }
    
    /**
     * Inscriptions par période pour le graphique
     */
    public function registrationsByPeriod(string $period = 'month', ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $dateFormat = match($period) {
            'day' => '%Y-%m-%d',
            'week' => '%Y-W%W',
            'month' => '%Y-%m',
            'year' => '%Y',
            default => '%Y-%m',
        };
        
        $sql = "SELECT strftime(:date_format, date_creation) as period, COUNT(*) as count 
                FROM registrations 
                WHERE statut != 'annulee'";
        $params = [':date_format' => $dateFormat];
        
        if ($dateFrom) {
            $sql .= " AND date_creation >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND date_creation <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $sql .= " GROUP BY period ORDER BY period";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Inscriptions par catégorie pour le graphique
     */
    public function registrationsByCategory(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $sql = "SELECT c.nom as category, COUNT(r.id) as count 
                FROM registrations r 
                INNER JOIN events e ON r.event_id = e.id 
                INNER JOIN categories c ON e.category_id = c.id 
                WHERE r.statut != 'annulee'";
        $params = [];
        
        if ($dateFrom) {
            $sql .= " AND r.date_inscription >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        
        if ($dateTo) {
            $sql .= " AND r.date_inscription <= :date_to";
            $params[':date_to'] = $dateTo;
        }
        
        $sql .= " GROUP BY c.id, c.nom ORDER BY count DESC";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les événements avec un taux de remplissage élevé (places restantes faibles)
     * Seuil par défaut : ≤20% de places restantes (soit ≥80% rempli)
     *
     * @param int $thresholdPercent Seuil de places restantes en % (défaut 20 = 80% rempli)
     * @return array Liste d'événements avec : id, titre, date_debut, lieu, capacite, places_restantes, taux_remplissage
     */
    public function getLowCapacityEvents(int $thresholdPercent = 20): array
    {
        $sql = "SELECT e.id, e.titre, e.date_debut, e.lieu, e.capacite,
                       e.capacite - COUNT(r.id) as places_restantes,
                       CASE
                           WHEN e.capacite > 0 THEN ROUND(COUNT(r.id) * 100.0 / e.capacite, 1)
                           ELSE 0
                       END as taux_remplissage
                FROM events e
                LEFT JOIN registrations r ON r.event_id = e.id AND r.statut != 'annulee'
                WHERE e.statut = 'publie'
                  AND e.deleted_at IS NULL
                  AND e.date_debut >= date('now')
                  AND e.capacite > 0
                GROUP BY e.id, e.titre, e.date_debut, e.lieu, e.capacite
                HAVING places_restantes * 100.0 / e.capacite <= :threshold
                ORDER BY taux_remplissage DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':threshold', $thresholdPercent, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les inscriptions en attente depuis plus de X jours
     * Alerte pour les organisateurs : relancer les participants
     *
     * @param int $days Seuil en jours (défaut 7)
     * @return array Liste d'inscriptions avec : id, event_titre, event_date, participant_email, date_creation, jours_attente
     */
    public function getPendingRegistrationsAlert(int $days = 7): array
    {
        $sql = "SELECT r.id, e.titre as event_titre, e.date_debut as event_date, e.lieu as event_lieu,
                       p.email as participant_email, r.date_creation,
                       CAST((julianday('now') - julianday(r.date_creation)) AS INTEGER) as jours_attente
                FROM registrations r
                INNER JOIN events e ON r.event_id = e.id
                INNER JOIN participants p ON r.participant_id = p.id
                WHERE r.statut = 'en_attente'
                  AND e.deleted_at IS NULL
                  AND e.statut = 'publie'
                  AND CAST((julianday('now') - julianday(r.date_creation)) AS INTEGER) >= :days
                ORDER BY jours_attente DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
