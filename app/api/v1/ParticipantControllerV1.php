<?php

namespace app\api\v1;

use app\api\Reponse;
use app\models\Participant;
use app\services\ParticipantService;
use Flight;

/**
 * API v1 — participants (format historique).
 * Depreciee : voir DeprecationMiddleware et /api/v2.
 * Regles metier et validation partagees via ParticipantService (meme que le web).
 */
class ParticipantControllerV1
{
    private ParticipantService $service;
    private Participant $participants;

    public function __construct()
    {
        $db = Flight::db();
        $this->service       = new ParticipantService($db);
        $this->participants  = new Participant($db);
    }

    /** GET /api/v1/participants — liste JSON (tableau). */
    public function index(): void
    {
        $participants = $this->participants->findPaginated([], 1, 100);
        Reponse::ok(ParticipantPresenterV1::collection($participants));
    }

    /** GET /api/v1/participants/{id} — un participant ou 404. */
    public function show(string $id): void
    {
        $participant = $this->participants->find((int) $id);
        if ($participant === null) {
            Reponse::erreur('Participant introuvable', 404);
            return;
        }
        Reponse::ok(ParticipantPresenterV1::participant($participant));
    }

    /** POST /api/v1/participants — cree (201 + Location) ou 400/409. */
    public function store(): void
    {
        $data = $this->body();
        if ($data === null) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $result = $this->service->create($data);
        if (!$result['ok']) {
            $this->reponseErreur($result['errors']);
            return;
        }

        header('Location: /api/v1/participants/' . $result['id']);
        $created = $this->participants->find($result['id']);
        Reponse::ok(ParticipantPresenterV1::participant(
            $created ?? ['id' => $result['id'], 'user_id' => null] + $result['data'] + ['date_creation' => null]
        ), 201);
    }

    /** PUT /api/v1/participants/{id} — modifie ou 400/404. */
    public function update(string $id): void
    {
        $data = $this->body();
        if ($data === null) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        if ($this->participants->find((int) $id) === null) {
            Reponse::erreur('Participant introuvable', 404);
            return;
        }

        $result = $this->service->update((int) $id, $data);
        if (!$result['ok']) {
            if (isset($result['errors']['_404'])) {
                Reponse::erreur('Participant introuvable', 404);
                return;
            }
            $this->reponseErreur($result['errors']);
            return;
        }

        $updated = $this->participants->find((int) $id);
        Reponse::ok(ParticipantPresenterV1::participant(
            $updated ?? ['id' => (int) $id, 'user_id' => null] + $result['data'] + ['date_creation' => null]
        ));
    }

    /** DELETE /api/v1/participants/{id} — suppression logique, 204 ou 404/409. */
    public function destroy(string $id): void
    {
        $result = $this->service->delete((int) $id);
        if (!$result['ok']) {
            // Participant inexistant ou supprimable avec inscriptions actives
            if ($this->participants->find((int) $id) === null) {
                Reponse::erreur('Participant introuvable', 404);
            } else {
                Reponse::erreur($result['error'] ?? 'Suppression impossible', 409);
            }
            return;
        }

        Flight::response()->status(204);
    }

    /** Corps JSON de la requete, ou null si absent/invalide. */
    private function body(): ?array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    /** Renvoie l'erreur v1 "{ \"erreur\": \"champ : message\" }" (409 si email deja pris). */
    private function reponseErreur(array $errors): void
    {
        $first = reset($errors);
        $champ = (string) array_key_first($errors);
        $code  = str_contains((string) $first, 'déjà utilisée') ? 409 : 400;
        Reponse::erreur($champ . ' : ' . $first, $code);
    }
}
