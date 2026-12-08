<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\RegistrationRepository;
use app\repositories\EventRepository;
use app\services\RegistrationService;
use app\helpers\Flash;
use app\helpers\Csrf;

class RegistrationController
{
    protected Engine $app;
    private RegistrationRepository $registrationRepository;
    private EventRepository $eventRepository;
    private RegistrationService $registrationService;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->registrationRepository = new RegistrationRepository($app->db());
        $this->eventRepository = new EventRepository($app->db());
        $this->registrationService = new RegistrationService($app->db());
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
        
        $this->app->render('registrations/index', [
            'title' => 'Inscriptions',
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
     * Liste des inscriptions du participant connecté
     */
    public function myRegistrations()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }
        
        $request = $this->app->request();
        
        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = 10;
        $statut = $request->query->statut ?? null;
        
        $filters = array_filter([
            'statut' => $statut,
        ], fn($v) => $v !== null && $v !== '');
        
        $registrations = $this->registrationRepository->findPaginated($filters, $page, $perPage, $userId);
        $total = $this->registrationRepository->countFiltered($filters, $userId);
        
        $totalPages = (int) ceil($total / $perPage);
        
        $this->app->render('registrations/my-registrations', [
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
     * Inscrire un participant à un événement
     */
    public function store(string $eventId)
    {
        $eventId = (int) $eventId;
        $request = $this->app->request();
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }
        
        // Vérifier le jeton CSRF
        if (!Csrf::verifyToken($request->data->csrf_token ?? '')) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/events/' . $eventId);
            return;
        }
        
        // Récupérer les données du formulaire
        $typeBillet = $request->data->type_billet ?? 'standard';
        $quantite = max(1, (int) ($request->data->quantite ?? 1));
        
        // Récupérer l'événement pour le prix
        $event = $this->eventRepository->find($eventId);
        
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
        $result = $this->registrationService->registerToEvent($userId, $eventId, $lines);
        
        if ($result['success']) {
            Flash::success('Inscription réussie !');
            $this->app->redirect('/my-registrations');
        } else {
            Flash::error($result['error']);
            $this->app->redirect('/events/' . $eventId);
        }
    }
    
    /**
     * Annuler une inscription
     */
    public function cancel(string $eventId)
    {
        $eventId = (int) $eventId;
        $request = $this->app->request();
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }
        
        // Vérifier le jeton CSRF
        if (!Csrf::verifyToken($request->data->csrf_token ?? '')) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/my-registrations');
            return;
        }
        
        // Trouver l'inscription
        $sql = "SELECT id FROM registrations WHERE participant_id = :user_id AND event_id = :event_id AND statut != 'annulee'";
        $stmt = $this->app->db()->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':event_id' => $eventId]);
        $registration = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$registration) {
            Flash::error('Inscription non trouvée');
            $this->app->redirect('/my-registrations');
            return;
        }
        
        // Annuler l'inscription
        $result = $this->registrationService->cancelRegistration($registration['id'], $userId);
        
        if ($result) {
            Flash::success('Inscription annulée avec succès');
        } else {
            Flash::error('Erreur lors de l\'annulation');
        }
        
        $this->app->redirect('/my-registrations');
    }
}
