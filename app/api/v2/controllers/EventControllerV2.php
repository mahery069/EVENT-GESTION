<?php

namespace app\api\v2\controllers;

use flight\Engine;
use app\models\Event;
use app\api\v2\presenters\EventPresenterV2;

class EventControllerV2
{
    private Engine $app;
    private Event $eventsModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $db = $app->db();
        $this->eventsModel = new Event($db);
    }

    /**
     * GET /api/v2/events - Liste des événements avec pagination et filtres
     */
    public function index()
    {
        $request = $this->app->request();

        $page = max(1, (int) ($request->query->page ?? 1));
        $limite = max(1, min(100, (int) ($request->query->limite ?? 10)));
        $sortBy = $request->query->sort ?? 'date_debut';
        $sortOrder = $request->query->order ?? 'ASC';

        $filters = [
            'search' => trim($request->query->search ?? ''),
            'category_id' => $request->query->categorie ?? '', // v2 utilise 'categorie'
            'statut' => $request->query->statut ?? '',
            'date_from' => $request->query->date_from ?? '',
            'date_to' => $request->query->date_to ?? '',
        ];

        $filters = array_filter($filters, fn($value) => $value !== '');

        $decalage = ($page - 1) * $limite;
        $events = $this->eventsModel->findPaginated($filters, $page, $limite, $sortBy, $sortOrder, $decalage);
        $total = $this->eventsModel->compter($filters);

        $formattedEvents = EventPresenterV2::formatCollection($events, $page, $limite, $total);

        $this->app->json($formattedEvents, 200);
    }

    /**
     * GET /api/v2/events/@id - Détail d'un événement
     */
    public function show($id)
    {
        $event = $this->eventsModel->find($id);

        if (!$event) {
            $this->app->json([
                'erreur' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Événement non trouvé',
                ],
            ], 404);
            return;
        }

        $formattedEvent = EventPresenterV2::format($event);

        $this->app->json($formattedEvent, 200);
    }

    /**
     * POST /api/v2/events - Création d'un événement
     */
    public function store()
    {
        $request = $this->app->request();
        $body = $request->getBody();

        $payload = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            $this->app->json([
                'erreur' => [
                    'code' => 'INVALID_JSON',
                    'message' => 'Un objet JSON valide est requis',
                ],
            ], 400);
            return;
        }

        [$data, $errors] = $this->normalizeAndValidate($payload);
        if ($this->respondValidationErrors($errors)) {
            return;
        }

        $data['organizer_id'] = 3;

        try {
            $id = $this->eventsModel->create($data);

            $createdEvent = $this->eventsModel->find($id);
            $formattedEvent = EventPresenterV2::format($createdEvent);

            $this->app->json($formattedEvent, 201);
            $this->app->response()->header('Location', '/api/v2/events/' . $id);
        } catch (\Exception $e) {
            $this->app->json([
                'erreur' => [
                    'code' => 'SERVER_ERROR',
                    'message' => 'Erreur lors de la création : ' . $e->getMessage(),
                ],
            ], 400);
        }
    }

    /**
     * PUT /api/v2/events/@id - Modification d'un événement
     */
    public function update($id)
    {
        $request = $this->app->request();
        $body = $request->getBody();

        $event = $this->eventsModel->find($id);
        if (!$event) {
            $this->app->json([
                'erreur' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Événement non trouvé',
                ],
            ], 404);
            return;
        }

        $payload = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            $this->app->json([
                'erreur' => [
                    'code' => 'INVALID_JSON',
                    'message' => 'Un objet JSON valide est requis',
                ],
            ], 400);
            return;
        }

        [$data, $errors] = $this->normalizeAndValidate($payload);
        if ($this->respondValidationErrors($errors)) {
            return;
        }

        try {
            $success = $this->eventsModel->update($id, $data);

            if ($success) {
                $updatedEvent = $this->eventsModel->find($id);
                $formattedEvent = EventPresenterV2::format($updatedEvent);
                $this->app->json($formattedEvent, 200);
            } else {
                $this->app->json([
                    'erreur' => [
                        'code' => 'UPDATE_ERROR',
                        'message' => 'Erreur lors de la modification',
                    ],
                ], 400);
            }
        } catch (\Exception $e) {
            $this->app->json([
                'erreur' => [
                    'code' => 'SERVER_ERROR',
                    'message' => 'Erreur lors de la modification : ' . $e->getMessage(),
                ],
            ], 400);
        }
    }

    /**
     * DELETE /api/v2/events/@id - Suppression logique d'un événement
     */
    public function delete($id)
    {
        $event = $this->eventsModel->find($id);
        if (!$event) {
            $this->app->json([
                'erreur' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Événement non trouvé',
                ],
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
                'erreur' => [
                    'code' => 'SERVER_ERROR',
                    'message' => 'Erreur lors de la suppression : ' . $e->getMessage(),
                ],
            ], 400);
        }
    }

    /**
     * Adapte le contrat v2 au modèle et expose les erreurs avec les noms v2.
     */
    private function normalizeAndValidate(array $payload): array
    {
        $data = EventPresenterV2::toModel($payload);
        $errors = Event::valider($data, $this->app->db());

        if (isset($errors['date_debut'])) {
            $errors['date_evenement'] = $errors['date_debut'];
            unset($errors['date_debut']);
        }
        if (isset($errors['prix'])) {
            $errors['prix.valeur'] = $errors['prix'];
            unset($errors['prix']);
        }

        $price = $payload['prix'] ?? null;
        if (!is_array($price)) {
            unset($errors['prix.valeur']);
            $errors['prix'] = 'Le prix doit être un objet contenant valeur et devise';
        } elseif (($price['devise'] ?? null) !== 'MGA') {
            $errors['prix.devise'] = 'La devise doit être MGA';
        }

        return [$data, $errors];
    }

    private function respondValidationErrors(array $errors): bool
    {
        if ($errors === []) {
            return false;
        }

        $this->app->json([
            'erreur' => [
                'code' => 'VALIDATION',
                'message' => 'Erreur de validation',
                'champs' => $errors,
            ],
        ], 400);

        return true;
    }
}
