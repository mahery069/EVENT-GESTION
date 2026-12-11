<?php

namespace app\services;

use PDO;

class PaymentService
{
    private PDO $db;
    private RegistrationService $registrationService;

    public function __construct(PDO $db, RegistrationService $registrationService)
    {
        $this->db = $db;
        $this->registrationService = $registrationService;
    }
    
    /**
     * Enregistre un paiement pour une inscription
     * Met à jour le statut de l'inscription (en attente, payé, partiel)
     */
    public function recordPayment(int $registrationId, float $montant, string $mode): array
    {
        try {
            $this->db->beginTransaction();
            
            // Vérifier que l'inscription existe
            $stmt = $this->db->prepare("SELECT total, statut FROM registrations WHERE id = :id");
            $stmt->execute([':id' => $registrationId]);
            $registration = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$registration) {
                throw new \Exception('Inscription non trouvée');
            }
            
            // Calculer le total des paiements existants
            $stmt = $this->db->prepare("SELECT COALESCE(SUM(montant), 0) as paid FROM payments WHERE registration_id = :registration_id AND statut = 'valide'");
            $stmt->execute([':registration_id' => $registrationId]);
            $alreadyPaid = (float) $stmt->fetch(PDO::FETCH_ASSOC)['paid'];
            
            // Vérifier que le paiement ne dépasse pas le total
            if ($alreadyPaid + $montant > $registration['total']) {
                throw new \Exception('Le paiement dépasse le montant total de l\'inscription');
            }
            
            // Enregistrer le paiement
            $stmt = $this->db->prepare("INSERT INTO payments (registration_id, montant, mode, statut) VALUES (:registration_id, :montant, :mode, 'valide')");
            $stmt->execute([
                ':registration_id' => $registrationId,
                ':montant' => $montant,
                ':mode' => $mode,
            ]);
            
            // Mettre à jour le statut de l'inscription
            $newTotalPaid = $alreadyPaid + $montant;
            $this->updateRegistrationStatus($registrationId, $newTotalPaid, $registration['total']);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'payment_id' => (int) $this->db->lastInsertId(),
                'new_total_paid' => $newTotalPaid,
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
     * Met à jour le statut d'une inscription en fonction du montant payé
     * Utilise RegistrationService::changeStatus() pour assurer la traçabilité
     */
    private function updateRegistrationStatus(int $registrationId, float $paidAmount, float $totalAmount): void
    {
        if ($paidAmount >= $totalAmount) {
            // Paiement complet -> confirmé (userId null = système)
            $this->registrationService->changeStatus($registrationId, 'confirmee', null, 'Paiement complet automatiquement');
        }
        // Si paiement partiel, le statut reste 'en_attente' (pas de changement nécessaire)
    }
    
    /**
     * Récupère l'historique des paiements d'une inscription
     */
    public function getPayments(int $registrationId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE registration_id = :registration_id ORDER BY date_paiement DESC");
        $stmt->execute([':registration_id' => $registrationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Calcule le solde restant d'une inscription
     */
    public function getRemainingBalance(int $registrationId): float
    {
        $stmt = $this->db->prepare("SELECT total FROM registrations WHERE id = :id");
        $stmt->execute([':id' => $registrationId]);
        $registration = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$registration) {
            return 0;
        }
        
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(montant), 0) as paid FROM payments WHERE registration_id = :registration_id AND statut = 'valide'");
        $stmt->execute([':registration_id' => $registrationId]);
        $paid = (float) $stmt->fetch(PDO::FETCH_ASSOC)['paid'];
        
        return max(0, $registration['total'] - $paid);
    }
}
