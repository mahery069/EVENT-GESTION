<?php

namespace app\services;

use PDO;

class RegistrationService
{
    private PDO $db;
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    /**
     * Inscrit un participant à un événement
     * Dans une transaction : vérifie les places restantes, crée l'inscription et ses lignes, calcule le total
     */
    public function registerToEvent(int $participantId, int $eventId, array $lines): array
    {
        try {
            $this->db->beginTransaction();
            
            // Vérifier les places restantes
            $stmt = $this->db->prepare("SELECT capacite, statut FROM events WHERE id = :id AND deleted_at IS NULL");
            $stmt->execute([':id' => $eventId]);
            $event = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$event) {
                throw new \Exception('Événement non trouvé');
            }
            
            if ($event['statut'] !== 'publie') {
                throw new \Exception('L\'événement n\'est pas publié');
            }
            
            // Compter les inscrits actuels
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE event_id = :event_id AND statut != 'annulee'");
            $stmt->execute([':event_id' => $eventId]);
            $inscritsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Calculer le total des places demandées
            $totalPlaces = 0;
            foreach ($lines as $line) {
                $totalPlaces += $line['quantite'];
            }
            
            if ($inscritsCount + $totalPlaces > $event['capacite']) {
                throw new \Exception('Il n\'y a pas assez de places disponibles');
            }
            
            // Vérifier si déjà inscrit (contrainte UNIQUE en base, mais vérification explicite)
            if ($this->isAlreadyRegistered($participantId, $eventId)) {
                throw new \Exception('Vous êtes déjà inscrit à cet événement');
            }
            
            // Créer l'inscription
            $total = 0;
            foreach ($lines as $line) {
                $total += $line['quantite'] * $line['prix_unitaire'];
            }
            
            $stmt = $this->db->prepare("INSERT INTO registrations (participant_id, event_id, statut, total) VALUES (:participant_id, :event_id, 'en_attente', :total)");
            $stmt->execute([
                ':participant_id' => $participantId,
                ':event_id' => $eventId,
                ':total' => $total,
            ]);
            
            $registrationId = (int) $this->db->lastInsertId();
            
            // Créer les lignes d'inscription
            foreach ($lines as $line) {
                $stmt = $this->db->prepare("INSERT INTO registration_lines (registration_id, type_billet, quantite, prix_unitaire) VALUES (:registration_id, :type_billet, :quantite, :prix_unitaire)");
                $stmt->execute([
                    ':registration_id' => $registrationId,
                    ':type_billet' => $line['type_billet'],
                    ':quantite' => $line['quantite'],
                    ':prix_unitaire' => $line['prix_unitaire'],
                ]);
            }
            
            $this->db->commit();

            return [
                'success' => true,
                'registration_id' => $registrationId,
                'total' => $total,
            ];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Vérifie si un participant est déjà inscrit à un événement
     */
    public function isAlreadyRegistered(int $participantId, int $eventId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE participant_id = :participant_id AND event_id = :event_id AND statut != 'annulee'");
        $stmt->execute([
            ':participant_id' => $participantId,
            ':event_id' => $eventId,
        ]);
        
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
    }
    
    /**
     * Annule une inscription
     */
    public function cancelRegistration(int $registrationId, int $participantId): bool
    {
        return $this->changeStatus($registrationId, 'annulee', $participantId, 'Annulation par le participant');
    }

    /**
     * Change le statut d'une inscription et enregistre l'historique
     * Transaction atomique : UPDATE registrations + INSERT registration_status_history
     *
     * @param int $registrationId ID de l'inscription
     * @param string $newStatus Nouveau statut (en_attente, confirmee, annulee)
     * @param int|null $userId ID de l'utilisateur qui fait le changement (peut être null pour système)
     * @param string|null $reason Raison du changement
     * @return bool Succès de l'opération
     */
    public function changeStatus(int $registrationId, string $newStatus, ?int $userId = null, ?string $reason = null): bool
    {
        // Valider le nouveau statut
        $validStatuses = ['en_attente', 'confirmee', 'annulee'];
        if (!in_array($newStatus, $validStatuses, true)) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            // Récupérer le statut actuel
            $stmt = $this->db->prepare("SELECT statut FROM registrations WHERE id = :id");
            $stmt->execute([':id' => $registrationId]);
            $registration = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$registration) {
                $this->db->rollBack();
                return false;
            }

            $oldStatus = $registration['statut'];

            // Si même statut, ne rien faire (mais retourner true)
            if ($oldStatus === $newStatus) {
                $this->db->commit();
                return true;
            }

            // Déterminer le rôle de l'utilisateur et s'il est propriétaire
            $userRole = RegistrationPolicy::getSystemRole(); // défaut = système
            $isOwner = false;

            if ($userId !== null) {
                // Récupérer le rôle de l'utilisateur
                $stmt = $this->db->prepare("SELECT role FROM users WHERE id = :id");
                $stmt->execute([':id' => $userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $userRole = $user['role'] ?? 'participant';

                // Vérifier si l'utilisateur est le participant propriétaire de l'inscription
                $stmt = $this->db->prepare("SELECT participant_id FROM registrations WHERE id = :id");
                $stmt->execute([':id' => $registrationId]);
                $reg = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($reg) {
                    $stmt = $this->db->prepare("SELECT id FROM participants WHERE user_id = :user_id AND id = :participant_id");
                    $stmt->execute([':user_id' => $userId, ':participant_id' => $reg['participant_id']]);
                    $isOwner = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
                }
            }

            // Valider la transition via la Policy
            if (!RegistrationPolicy::canTransition($oldStatus, $newStatus, $userRole, $isOwner)) {
                $this->db->rollBack();
                return false;
            }

            // Mettre à jour le statut de l'inscription
            $stmt = $this->db->prepare("UPDATE registrations SET statut = :statut WHERE id = :id");
            $stmt->execute([
                ':statut' => $newStatus,
                ':id' => $registrationId,
            ]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }

            // Enregistrer dans l'historique
            $stmt = $this->db->prepare(
                "INSERT INTO registration_status_history (registration_id, old_status, new_status, changed_by_user_id, reason)
                 VALUES (:registration_id, :old_status, :new_status, :changed_by_user_id, :reason)"
            );
            $stmt->execute([
                ':registration_id' => $registrationId,
                ':old_status' => $oldStatus,
                ':new_status' => $newStatus,
                ':changed_by_user_id' => $userId,
                ':reason' => $reason,
            ]);

            // Audit : changement de statut inscription
            AuditService::logAction('registration_status_changed', 'registration', $registrationId, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
                'changed_by_user_id' => $userId,
            ]);

            $this->db->commit();
            return true;

        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
