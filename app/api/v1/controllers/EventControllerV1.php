<?php

namespace app\api\v1\controllers;

use flight\Engine;
use app\models\Event;
use app\api\v1\presenters\EventPresenterV1;

class EventControllerV1
{
    protected Engine $app;
    private Event $eventsModel;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $db = $app->db();
        $this->eventsModel = new Event($db);
    }
    
    /**
     * GET /api/v1/events - Liste des événements en JSON (format plat v1)
     */
    public function index()
    {
        $request = $this->app->request();

        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = max(5, min(100, (int) $request->query->per_page ?? 10));
        $sortBy = $request->query->sort ?? 'date_debut';
        $sortOrder = $request->query->order ?? 'ASC';

        $filters = [
            'search' => trim($request->query->search ?? ''),
            'category_id' => $request->query->category_id ?? '',
            'statut' => $request->query->statut ?? '',
            'date_from' => $request->query->date_from ?? '',
            'date_to' => $request->query->date_to ?? '',
        ];

        $filters = array_filter($filters, fn($value) => $value !== '');

        $events = $this->eventsModel->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);

        // Format plat v1 - sans enveloppe data/meta
        $formattedEvents = EventPresenterV1::formatCollection($events);

        $this->app->json($formattedEvents, 200);
    }
    
    /**
     * GET /api/v1/events/@id - Détail d'un événement en JSON (format plat v1)
     */
    public function show($id)
    {
        $event = $this->eventsModel->find($id);

        if (!$event) {
            $this->app->json([
                'erreur' => 'Événement non trouvé',
            ], 404);
            return;
        }

        // Format plat v1
        $formattedEvent = EventPresenterV1::format($event);

        $this->app->json($formattedEvent, 200);
    }
    
    /**
     * POST /api/v1/events - Création d'un événement
     */
    public function store()
    {
        $request = $this->app->request();
        $body = $request->getBody();

        // Valider le JSON
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->app->json([
                'erreur' => 'JSON invalide',
            ], 400);
            return;
        }

        // Validation partagée via Event::valider
        $db = $this->app->db();
        $errors = \app\models\Event::valider($data, $db);

        if (!empty($errors)) {
            // Format v1 : { "erreur": "champ : message" }
            $firstError = array_key_first($errors);
            $this->app->response()->status(400);
            $this->app->response()->header('Content-Type', 'application/json');
            $this->app->response()->write(json_encode([
                'erreur' => "$firstError : " . $errors[$firstError],
            ]));
            return;
        }

        // organizer_id fixe pour l'API (pas de session)
        $data['organizer_id'] = 3; // ID de test

        try {
            $id = $this->eventsModel->create($data);

            // Format plat v1 - retourne l'objet créé
            $createdEvent = $this->eventsModel->find($id);
            $formattedEvent = EventPresenterV1::format($createdEvent);

            $this->app->json($formattedEvent, 201);
            $this->app->response()->header('Location', '/api/v1/events/' . $id);
        } catch (\Exception $e) {
            $this->app->json([
                'erreur' => 'Erreur lors de la création : ' . $e->getMessage(),
            ], 400);
        }
    }
    
    /**
     * PUT /api/v1/events/@id - Modification d'un événement
     */
    public function update($id)
    {
        $request = $this->app->request();
        $body = $request->getBody();

        // Vérifier que l'événement existe
        $event = $this->eventsModel->find($id);
        if (!$event) {
            $this->app->json([
                'erreur' => 'Événement non trouvé',
            ], 404);
            return;
        }

        // Valider le JSON
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->app->json([
                'erreur' => 'JSON invalide',
            ], 400);
            return;
        }

        // Validation partagée via Event::valider
        $db = $this->app->db();
        $errors = \app\models\Event::valider($data, $db);

        if (!empty($errors)) {
            // Format v1 : { "erreur": "champ : message" }
            $firstError = array_key_first($errors);
            $this->app->response()->status(400);
            $this->app->response()->header('Content-Type', 'application/json');
            $this->app->response()->write(json_encode([
                'erreur' => "$firstError : " . $errors[$firstError],
            ]));
            return;
        }

        try {
            $success = $this->eventsModel->update($id, $data);

            if ($success) {
                $updatedEvent = $this->eventsModel->find($id);
                $formattedEvent = EventPresenterV1::format($updatedEvent);
                $this->app->json($formattedEvent, 200);
            } else {
                $this->app->json([
                    'erreur' => 'Erreur lors de la modification',
                ], 400);
            }
        } catch (\Exception $e) {
            $this->app->json([
                'erreur' => 'Erreur lors de la modification : ' . $e->getMessage(),
            ], 400);
        }
    }
    
    /**
     * DELETE /api/v1/events/@id - Suppression logique d'un événement
     */
    public function delete($id)
    {
        // Vérifier que l'événement existe
        $event = $this->eventsModel->find($id);
        if (!$event) {
            $this->app->json([
                'erreur' => 'Événement non trouvé',
            ], 404);
            return;
        }

        try {
            $db = $this->app->db();
            $stmt = $db->prepare("UPDATE events SET deleted_at = datetime('now') WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $this->app->response()->status(204);
            $this->app->response()->header('Content-Type', 'application/json');
            $this->app->response()->write('');
        } catch (\Exception $e) {
            $this->app->json([
                'erreur' => 'Erreur lors de la suppression : ' . $e->getMessage(),
            ], 400);
        }
    }
}
