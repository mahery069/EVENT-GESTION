<?php

namespace app\api\v2;

use app\api\Reponse;
use app\models\Participant;
use app\services\ParticipantService;
use Flight;

/**
 * API v2 — participants (format enrichi, successeur de la v1).
 * Nouvelles capacites : pagination ?page&limite, filtre ?recherche=,
 * erreurs structurees { erreur: { code, message, champs } }.
 */
class ParticipantControllerV2
{
    private ParticipantService $service;
    private Participant $participants;

    public function __construct()
    {
        $db = Flight::db();
        $this->service       = new ParticipantService($db);
        $this->participants  = new Participant($db);
    }

    /** GET /api/v2/participants — liste paginee et filtree. */
    public function index(): void
    {
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $limite = max(1, min(100, (int) ($_GET['limite'] ?? 20)));

        $filters = [];
        $recherche = trim((string) ($_GET['recherche'] ?? ''));
        if ($recherche !== '') {
            $filters['search'] = $recherche;
        }

        $participants = $this->participants->findPaginated($filters, $page, $limite);
        $total = $this->participants->countFiltered($filters);

        Reponse::ok(ParticipantPresenterV2::collection($participants, $total, $page, $limite));
    }

    /** GET /api/v2/participants/{id} — un participant ou 404 structure. */
    public function show(string $id): void
    {
        $participant = $this->participants->find((int) $id);
        if ($participant === null) {
            $this->erreur('NOT_FOUND', 'Participant introuvable');
            return;
        }
        Reponse::ok(ParticipantPresenterV2::participant($participant));
    }

    /** POST /api/v2/participants — cree (201 + Location) ou 400/409. */
    public function store(): void
    {
        $data = $this->body();
        if ($data === null) {
            $this->erreur('BAD_REQUEST', 'Corps JSON invalide');
            return;
        }

        $result = $this->service->create($data);
        if (!$result['ok']) {
            $this->reponseErreurs($result['errors']);
            return;
        }

        header('Location: /api/v2/participants/' . $result['id']);
        $created = $this->participants->find($result['id']);
        Reponse::ok(ParticipantPresenterV2::participant(
            $created ?? ['id' => $result['id'], 'user_id' => null] + $result['data'] + ['date_creation' => null]
        ), 201);
    }

    /** PUT /api/v2/participants/{id} — modifie ou 400/404. */
    public function update(string $id): void
    {
        $data = $this->body();
        if ($data === null) {
            $this->erreur('BAD_REQUEST', 'Corps JSON invalide');
            return;
        }
        if ($this->participants->find((int) $id) === null) {
            $this->erreur('NOT_FOUND', 'Participant introuvable');
            return;
        }

        $result = $this->service->update((int) $id, $data);
        if (!$result['ok']) {
            if (isset($result['errors']['_404'])) {
                $this->erreur('NOT_FOUND', 'Participant introuvable');
                return;
            }
            $this->reponseErreurs($result['errors']);
            return;
        }

        $updated = $this->participants->find((int) $id);
        Reponse::ok(ParticipantPresenterV2::participant(
            $updated ?? ['id' => (int) $id, 'user_id' => null] + $result['data'] + ['date_creation' => null]
        ));
    }

    /** DELETE /api/v2/participants/{id} — suppression logique, 204 ou 404/409. */
    public function destroy(string $id): void
    {
        $result = $this->service->delete((int) $id);
        if (!$result['ok']) {
            if ($this->participants->find((int) $id) === null) {
                $this->erreur('NOT_FOUND', 'Participant introuvable');
            } else {
                $this->erreur('CONFLICT', $result['error'] ?? 'Suppression impossible');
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

    /** Erreur v2 simple : { "erreur": { code, message, champs } } */
    private function erreur(string $code, string $message): void
    {
        Reponse::ok(['erreur' => ['code' => $code, 'message' => $message, 'champs' => []]], $this->statusPour($code));
    }

    /** Erreurs de validation v2, champ par champ. */
    private function reponseErreurs(array $errors): void
    {
        $conflit = false;
        foreach ($errors as $message) {
            if (str_contains((string) $message, 'déjà utilisée')) {
                $conflit = true;
            }
        }
        Reponse::ok([
            'erreur' => [
                'code'    => $conflit ? 'CONFLICT' : 'VALIDATION',
                'message' => $conflit ? 'Conflit de donnee' : 'Donnees invalides',
                'champs'  => $errors,
            ],
        ], $conflit ? 409 : 400);
    }

    private function statusPour(string $code): int
    {
        return match ($code) {
            'NOT_FOUND' => 404,
            'CONFLICT'  => 409,
            default     => 400,
        };
    }
}
