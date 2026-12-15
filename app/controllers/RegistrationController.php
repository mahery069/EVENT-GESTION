<?php

namespace app\controllers;

use flight\Engine;
use app\models\Participant;
use app\models\Registration;
use app\models\Event;
use app\services\RegistrationService;
use app\helpers\Flash;
use app\helpers\Csrf;
use app\helpers\PageRenderer;

class RegistrationController
{
    protected Engine $app;
    private Registration $registrationsModel;
    private Event $eventsModel;
    private Participant $participants;
    private RegistrationService $registrationService;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->registrationsModel = new Registration($app->db());
        $this->eventsModel = new Event($app->db());
        $this->participants = new Participant($app->db());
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

        $registrations = $this->registrationsModel->findPaginated($filters, $page, $perPage);
        $total = $this->registrationsModel->countFiltered($filters);

        $totalPages = (int) ceil($total / $perPage);

        // Récupérer les événements pour le filtre
        $events = $this->eventsModel->findPaginated([], 1, 1000); // tous les événements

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
        $participantId = $this->participants->findIdByUserId($userId);
        if ($participantId === null) {
            Flash::error('Profil participant introuvable');
            $this->app->redirect('/profile');
            return;
        }

        $request = $this->app->request();

        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = 10;
        $statut = $request->query->statut ?? null;

        $filters = array_filter([
            'statut' => $statut,
        ], fn($v) => $v !== null && $v !== '');

        $registrations = $this->registrationsModel->findPaginated($filters, $page, $perPage, $participantId);
        $total = $this->registrationsModel->countFiltered($filters, $participantId);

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
     * Inscrire un participant à un événement
     */
    public function store(string $id)
    {
        $id = (int) $id;
        $request = $this->app->request();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }

        // Récupérer le participant_id depuis le user_id
        $participantId = $this->participants->findIdByUserId($userId);
        if ($participantId === null) {
            Flash::error('Profil participant introuvable');
            $this->app->redirect('/profile');
            return;
        }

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
        $event = $this->eventsModel->find($id);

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
    public function cancel(string $id)
    {
        $id = (int) $id;
        $request = $this->app->request();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            $this->app->redirect('/login');
            return;
        }

        // Récupérer le participant_id depuis le user_id
        $participantId = $this->participants->findIdByUserId($userId);
        if ($participantId === null) {
            Flash::error('Profil participant introuvable');
            $this->app->redirect('/profile');
            return;
        }

        // Vérifier le jeton CSRF
        if (!Csrf::verifyCsrf()) {
            Flash::error('Erreur de sécurité : jeton invalide');
            $this->app->redirect('/my-registrations');
            return;
        }

        // Trouver l'inscription
        $registration = $this->registrationsModel->findActiveByParticipantAndEvent($participantId, $id);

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
