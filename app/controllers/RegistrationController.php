<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\RegistrationRepository;
use app\repositories\EventRepository;
use app\services\RegistrationService;
use app\services\PaymentService;
use app\helpers\Flash;
use app\helpers\Csrf;
use app\helpers\PageRenderer;

class RegistrationController
{
    protected Engine $app;
    private RegistrationRepository $registrationRepository;
    private EventRepository $eventRepository;
    private RegistrationService $registrationService;
    private PaymentService $paymentService;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->registrationRepository = new RegistrationRepository($app->db());
        $this->eventRepository = new EventRepository($app->db());
        $this->registrationService = new RegistrationService($app->db());
        $this->paymentService = new PaymentService($app->db(), $this->registrationService);
    }
    
    /**
     * Liste des inscriptions (organisateur, responsable, admin)
     */
    public function index()
    {
        $request = $this->app->request();

        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = 10;
        $eventId = $request->query->event_id ?? null;
        $statut = $request->query->statut ?? null;

        $filters = array_filter([
            'event_id' => $eventId,
            'statut' => $statut,
        ], fn($v) => $v !== null && $v !== '');

        $registrations = $this->registrationRepository->findPaginated($filters, $page, $perPage);
        $total = $this->registrationRepository->countFiltered($filters);

        $totalPages = (int) ceil($total / $perPage);

        // Récupérer les événements pour le filtre
        $events = $this->eventRepository->findPaginated([], 1, 1000); // tous les événements

        PageRenderer::render('registrations/index', [
            'title' => 'Inscriptions',
            'registrations' => $registrations,
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'per_page' => $perPage,
                'total_items' => $total,
            ],
            'filters' => $filters,
            'events' => $events,
        ]);
    }
    
    /**
     * Liste des inscriptions du participant connecté
     */
    public function myRegistrations()
    {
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

        $request = $this->app->request();

        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = 10;
        $statut = $request->query->statut ?? null;

        $filters = array_filter([
            'statut' => $statut,
        ], fn($v) => $v !== null && $v !== '');

        $registrations = $this->registrationRepository->findPaginated($filters, $page, $perPage, $participantId);
        $total = $this->registrationRepository->countFiltered($filters, $participantId);

        $totalPages = (int) ceil($total / $perPage);

        PageRenderer::render('registrations/my-registrations', [
            'title' => 'Mes inscriptions',
            'registrations' => $registrations,
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'per_page' => $perPage,
                'total_items' => $total,
            ],
            'filters' => $filters,
        ]);
    }

    /**
     * Détail d'une inscription (participant : ses inscriptions, organisateur+ : toutes)
     */
    public function show(int $id)
    {
        $userId = $_SESSION['user_id'] ?? null;
        $userRole = $_SESSION['role'] ?? 'visiteur';

        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }

        $registration = $this->registrationRepository->find($id);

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

        // Vérifier les droits d'accès
        $isOrganisateurPlus = in_array($userRole, ['organisateur', 'responsable', 'administrateur']);
        $isOwner = $participantId !== null && $registration['participant_id'] == $participantId;

        if (!$isOrganisateurPlus && !$isOwner) {
            Flash::error('Accès non autorisé');
            $this->app->redirect('/my-registrations');
            return;
        }

        // Récupérer les données liées
        $lines = $this->registrationRepository->getRegistrationLines($id);
        $payments = $this->paymentService->getPayments($id);
        $remainingBalance = $this->paymentService->getRemainingBalance($id);
        $history = $this->registrationRepository->getStatusHistory($id);

        PageRenderer::render('registrations/show', [
            'title' => 'Inscription #' . $id,
            'registration' => $registration,
            'lines' => $lines,
            'payments' => $payments,
            'remaining_balance' => $remainingBalance,
            'history' => $history,
            'is_organisateur_plus' => $isOrganisateurPlus,
            'is_owner' => $isOwner,
            'can_pay' => $isOwner && $remainingBalance > 0 && $registration['statut'] !== 'annulee',
            'can_cancel' => $isOwner && $registration['statut'] !== 'annulee',
        ]);
    }

    /**
     * Inscrire un participant à un événement
     */
    public function store(int $id)
    {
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

        // Vérifier le jeton CSRF
        if (!Csrf::verifyCsrf()) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/events/' . $id);
            return;
        }

        // Récupérer les données du formulaire
        $typeBillet = $request->data->type_billet ?? 'standard';
        $quantite = max(1, (int) ($request->data->quantite ?? 1));

        // Récupérer l'événement pour le prix
        $event = $this->eventRepository->find($id);

        if (!$event) {
            Flash::error('Événement non trouvé');
            $this->app->redirect('/events');
            return;
        }

        $lines = [
            [
                'type_billet' => $typeBillet,
                'quantite' => $quantite,
                'prix_unitaire' => $event['prix'],
            ],
        ];

        // Inscrire le participant
        $result = $this->registrationService->registerToEvent($participantId, $id, $lines);

        if ($result['success']) {
            Flash::success('Inscription réussie !');
            $this->app->redirect('/my-registrations');
        } else {
            Flash::error($result['error']);
            $this->app->redirect('/events/' . $id);
        }
    }

    /**
     * Annuler une inscription
     */
    public function cancel(int $id)
    {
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

        // Vérifier le jeton CSRF
        if (!Csrf::verifyCsrf()) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/my-registrations');
            return;
        }

        // Trouver l'inscription
        $sql = "SELECT id FROM registrations WHERE participant_id = :participant_id AND event_id = :event_id AND statut != 'annulee'";
        $stmt = $this->app->db()->prepare($sql);
        $stmt->execute([':participant_id' => $participantId, ':event_id' => $id]);
        $registration = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$registration) {
            Flash::error('Inscription non trouvée');
            $this->app->redirect('/my-registrations');
            return;
        }

        // Annuler l'inscription
        $result = $this->registrationService->cancelRegistration($registration['id'], $participantId);

        if ($result) {
            Flash::success('Inscription annulée avec succès');
        } else {
            Flash::error('Erreur lors de l\'annulation');
        }

        $this->app->redirect('/my-registrations');
    }
}
