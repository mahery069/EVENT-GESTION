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
        $stmt = $this->db->prepare("UPDATE registrations SET statut = 'annulee' WHERE id = :id AND participant_id = :participant_id");
        return $stmt->execute([
            ':id' => $registrationId,
            ':participant_id' => $participantId,
        ]);
    }
}
