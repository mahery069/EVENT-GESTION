<?php

namespace app\services;

use app\models\Event;
use PDO;

class EventService
{
    private PDO $db;
    private Event $events;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->events = new Event($db);
    }

    /**
     * Cree un evenement et journalise l'action.
     */
    public function createEvent(array $data): int
    {
        $id = $this->events->create($data);
        AuditService::logAction('create', 'event', $id, ['fields' => array_keys($data)]);
        return $id;
    }

    /**
     * Modifie un evenement : calcul des champs modifies, mise a jour,
     * journalisation et notification des participants si besoin.
     * Retourne ['ok' => bool, 'not_found' => bool, 'conflict' => bool]
     */
    public function updateEvent(int $id, array $data): array
    {
        $existing = $this->events->find($id);
        if (!$existing) {
            return ['ok' => false, 'not_found' => true, 'conflict' => false];
        }

        $changedFields = [];
        foreach (['titre', 'description', 'date_debut', 'lieu', 'capacite', 'prix', 'statut', 'category_id'] as $field) {
            if ((string) ($existing[$field] ?? '') !== (string) ($data[$field] ?? '')) {
                $changedFields[] = $field;
            }
        }

        if (!$this->events->update($id, $data)) {
            return ['ok' => false, 'not_found' => false, 'conflict' => true];
        }

        if ($changedFields) {
            AuditService::logAction('update', 'event', $id, ['fields' => $changedFields]);
            $cancelled = ($existing['statut'] ?? '') !== 'annule' && ($data['statut'] ?? '') === 'annule';
            $message = $cancelled
                ? 'L’événement « ' . (string) $data['titre'] . ' » a été annulé.'
                : 'L’événement « ' . (string) $data['titre'] . ' » a été modifié.';
            NotificationService::notifyParticipants($id, $message);
        }

        return ['ok' => true, 'not_found' => false, 'conflict' => false];
    }

    /**
     * Suppression logique d'un evenement + journal + notification.
     * Retourne ['ok' => bool, 'not_found' => bool, 'conflict' => bool]
     */
    public function deleteEvent(int $id): array
    {
        $event = $this->events->find($id);
        if (!$event) {
            return ['ok' => false, 'not_found' => true, 'conflict' => false];
        }
        if (!$this->events->softDelete($id)) {
            return ['ok' => false, 'not_found' => false, 'conflict' => true];
        }

        AuditService::logAction('delete', 'event', $id, ['mode' => 'soft_delete']);
        NotificationService::notifyParticipants(
            $id,
            'L’événement « ' . (string) $event['titre'] . ' » a été annulé.'
        );

        return ['ok' => true, 'not_found' => false, 'conflict' => false];
    }
    
    /**
     * Suppression logique d'un événement
     * Marque l'événement comme annulé ou supprimé au lieu de l'effacer
     */
    public function softDelete(int $eventId): bool
    {
        $sql = "UPDATE events SET deleted_at = datetime('now'), statut = 'annule' WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $eventId]);
    }
    
    /**
     * Annule un événement (change le statut mais ne le supprime pas)
     */
    public function cancelEvent(int $eventId): bool
    {
        $sql = "UPDATE events SET statut = 'annule' WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $eventId]);
    }
    
    /**
     * Vérifie si un événement a des inscriptions
     */
    public function hasRegistrations(int $eventId): bool
    {
        $sql = "SELECT COUNT(*) as count FROM registrations WHERE event_id = :event_id AND statut != 'annulee'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':event_id' => $eventId]);
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
    }
    
    /**
     * Vérifie si un événement a des paiements rattachés
     */
    public function hasPayments(int $eventId): bool
    {
        $sql = "SELECT COUNT(*) as count 
                FROM payments p 
                INNER JOIN registrations r ON p.registration_id = r.id 
                WHERE r.event_id = :event_id AND p.statut = 'valide'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':event_id' => $eventId]);
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
    }
    
    /**
     * Suppression définitive d'un événement (avec vérification des données liées)
     * Bloque l'effacement définitif s'il a des inscriptions
     */
    public function forceDelete(int $eventId): array
    {
        try {
            // Vérifier les inscriptions
            if ($this->hasRegistrations($eventId)) {
                return [
                    'success' => false,
                    'error' => 'Impossible de supprimer définitivement : l\'événement a des inscriptions actives',
                ];
            }
            
            // Vérifier les paiements
            if ($this->hasPayments($eventId)) {
                return [
                    'success' => false,
                    'error' => 'Impossible de supprimer définitivement : l\'événement a des paiements associés',
                ];
            }
            
            // Suppression définitive
            $sql = "DELETE FROM events WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $eventId]);
            
            return [
                'success' => true,
                'message' => 'Événement supprimé définitivement',
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Erreur lors de la suppression : ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Restaurer un événement supprimé (corbeille)
     *
     * Règle métier (Option A) : on restaure UNIQUEMENT l'événement.
     * Les inscriptions liées conservent leur statut actuel (annulee, confirmee, en_attente).
     * L'organisateur gère ensuite manuellement les inscriptions si besoin.
     *
     * @param int $eventId ID de l'événement à restaurer
     * @return array ['success' => bool, 'message' => string] ou ['success' => false, 'error' => string]
     */
    public function restore(int $eventId): array
    {
        try {
            $this->db->beginTransaction();

            // Vérifier que l'événement existe ET est en corbeille
            $checkSql = "SELECT id FROM events WHERE id = :id AND deleted_at IS NOT NULL";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([':id' => $eventId]);

            if (!$checkStmt->fetch(\PDO::FETCH_ASSOC)) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Événement introuvable ou pas dans la corbeille'];
            }

            // Option A : restaurer l'événement seul, sans toucher aux inscriptions
            $sql = "UPDATE events SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $eventId]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Aucune ligne modifiée : événement déjà restauré ou introuvable'];
            }

            $this->db->commit();

            return ['success' => true, 'message' => 'Événement restauré avec succès'];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => 'Erreur lors de la restauration : ' . $e->getMessage()];
        }
    }
    
    /**
     * Lister les événements supprimés (corbeille)
     */
    public function listTrashed(): array
    {
        $sql = "SELECT e.*, c.nom as category_nom 
                FROM events e 
                LEFT JOIN categories c ON e.category_id = c.id 
                WHERE e.deleted_at IS NOT NULL 
                ORDER BY e.deleted_at DESC";
        $stmt = $this->db->query($sql);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
