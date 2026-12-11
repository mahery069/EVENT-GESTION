<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\RegistrationRepository;
use app\services\PaymentService;
use app\helpers\Flash;
use app\helpers\Csrf;
use app\helpers\PageRenderer;

class PaymentController
{
    protected Engine $app;
    private RegistrationRepository $registrationRepository;
    private PaymentService $paymentService;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->registrationRepository = new RegistrationRepository($app->db());
        $this->paymentService = new PaymentService($app->db());
    }
    
    /**
     * Afficher l'historique des paiements d'une inscription
     */
    public function index(string $registrationId)
    {
        $registrationId = (int) $registrationId;
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }
        
        $registration = $this->registrationRepository->find($registrationId);
        
        if (!$registration) {
            Flash::error('Inscription non trouvée');
            $this->app->redirect('/my-registrations');
            return;
        }
        
        // Récupérer le participant_id depuis le user_id
        $stmt = $this->app->db()->prepare("SELECT id FROM participants WHERE user_id = :user_id AND deleted_at IS NULL");
        $stmt->execute([':user_id' => $userId]);
        $participant = $stmt->fetch(\PDO::FETCH_ASSOC);
        $participantId = $participant['id'] ?? null;

        // Vérifier que l'utilisateur est le participant ou a un rôle autorisé
        if ($participantId === null || ($registration['participant_id'] != $participantId && !in_array($_SESSION['role'] ?? '', ['responsable', 'administrateur']))) {
            Flash::error('Accès non autorisé');
            $this->app->redirect('/my-registrations');
            return;
        }
        
        $payments = $this->paymentService->getPayments($registrationId);
        $remainingBalance = $this->paymentService->getRemainingBalance($registrationId);
        $lines = $this->registrationRepository->getRegistrationLines($registrationId);
        
        PageRenderer::render('payments/index', [
            'title' => 'Paiements',
            'registration' => $registration,
            'payments' => $payments,
            'remaining_balance' => $remainingBalance,
            'lines' => $lines,
        ]);
    }
    
    /**
     * Afficher le formulaire de paiement
     */
    public function create(string $registrationId)
    {
        $registrationId = (int) $registrationId;
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }

        // Récupérer le participant_id depuis le user_id
        $stmt = $this->app->db()->prepare("SELECT id FROM participants WHERE user_id = :user_id AND deleted_at IS NULL");
        $stmt->execute([':user_id' => $userId]);
        $participant = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$participant) {
            Flash::error('Profil participant introuvable');
            $this->app->redirect('/profile');
            return;
        }
        $participantId = $participant['id'];

        $registration = $this->registrationRepository->find($registrationId);

        if (!$registration) {
            Flash::error('Inscription non trouvée');
            $this->app->redirect('/my-registrations');
            return;
        }

        if ($registration['participant_id'] != $participantId) {
            Flash::error('Accès non autorisé');
            $this->app->redirect('/my-registrations');
            return;
        }
        
        $remainingBalance = $this->paymentService->getRemainingBalance($registrationId);
        
        if ($remainingBalance <= 0) {
            Flash::info('Cette inscription est déjà entièrement payée');
            $this->app->redirect('/registrations/' . $registrationId . '/payments');
            return;
        }
        
        PageRenderer::render('payments/form', [
            'title' => 'Effectuer un paiement',
            'registration' => $registration,
            'remaining_balance' => $remainingBalance,
            'csrf_token' => Csrf::csrfToken(),
        ]);
    }
    
    /**
     * Enregistrer un paiement
     */
    public function store(string $registrationId)
    {
        $registrationId = (int) $registrationId;
        $request = $this->app->request();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }

        // Récupérer le participant_id depuis le user_id
        $stmt = $this->app->db()->prepare("SELECT id FROM participants WHERE user_id = :user_id AND deleted_at IS NULL");
        $stmt->execute([':user_id' => $userId]);
        $participant = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$participant) {
            Flash::error('Profil participant introuvable');
            $this->app->redirect('/profile');
            return;
        }
        $participantId = $participant['id'];

        $registration = $this->registrationRepository->find($registrationId);
        if (!$registration || $registration['participant_id'] != $participantId) {
            Flash::error('Accès non autorisé');
            $this->app->redirect('/my-registrations');
            return;
        }

        // Vérifier le jeton CSRF
        if (!Csrf::verifyCsrf()) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/registrations/' . $registrationId . '/payments/create');
            return;
        }
        
        $montant = (float) ($request->data->montant ?? 0);
        $mode = $request->data->mode ?? 'especes';
        
        if ($montant <= 0) {
            Flash::error('Le montant doit être positif');
            $this->app->redirect('/registrations/' . $registrationId . '/payments/create');
            return;
        }
        
        $result = $this->paymentService->recordPayment($registrationId, $montant, $mode);
        
        if ($result['success']) {
            Flash::success('Paiement enregistré avec succès');
            $this->app->redirect('/registrations/' . $registrationId . '/payments');
        } else {
            Flash::error($result['error']);
            $this->app->redirect('/registrations/' . $registrationId . '/payments/create');
        }
    }
}
