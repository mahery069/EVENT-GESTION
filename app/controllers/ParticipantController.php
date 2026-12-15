<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\models\Participant;
use app\services\ParticipantService;
use Flight;

/**
 * Controleur participants : gere uniquement la requete HTTP.
 * Validation et regles metier -> ParticipantService, donnees -> modele Participant.
 */
class ParticipantController
{
    private Participant $participants;
    private ParticipantService $participantService;

    public function __construct()
    {
        $db = Flight::db();
        $this->participants = new Participant($db);
        $this->participantService = new ParticipantService($db);
    }

    public function index(): void
    {
        $page = max(1, (int) $this->queryParam('page', '1'));
        $perPage = max(5, min(100, (int) $this->queryParam('per_page', '10')));
        $sortBy = $this->queryParam('sort', 'nom');
        $sortOrder = $this->queryParam('order', 'ASC');
        $filters = [
            'search' => trim($this->queryParam('search')),
            'compte' => $this->queryParam('compte'),
            'inscription' => $this->queryParam('inscription'),
        ];
        $participants = $this->participants->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);
        $total = $this->participants->countFiltered($filters);

        PageRenderer::render('participants/index', [
            'title' => 'Participants',
            'participants' => $participants,
            'filters' => $filters,
            'sort' => [
                'by' => \in_array($sortBy, ['nom', 'email', 'telephone', 'date_creation'], true) ? $sortBy : 'nom',
                'order' => strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC',
            ],
            'pagination' => [
                'current' => $page,
                'per_page' => $perPage,
                'total_items' => $total,
                'total_pages' => (int) ceil($total / $perPage),
            ],
            'message' => isset($_GET['cree']) ? 'Le participant a été créé.'
                : (isset($_GET['modifie']) ? 'Le participant a été modifié.'
                    : (isset($_GET['supprime']) ? 'Le participant a été supprimé.' : null)),
        ]);
    }

    public function show(string $id): void
    {
        $participant = $this->participants->findWithRegistrations((int) $id);
        if ($participant === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }

        PageRenderer::render('participants/show', [
            'title' => 'Fiche participant',
            'participant' => $participant,
        ]);
    }

    public function create(): void
    {
        $this->renderForm('Créer un participant', [], []);
    }

    public function store(): void
    {
        $this->checkCsrf();

        $result = $this->participantService->create($_POST);
        if (!$result['ok']) {
            $this->renderForm('Créer un participant', $result['data'] ?? [], $result['errors'] ?? []);
            return;
        }

        Flight::redirect('/participants/' . $result['id'] . '?cree=1');
    }

    public function edit(string $id): void
    {
        $participant = $this->participants->find((int) $id);
        if ($participant === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }
        $this->renderForm('Modifier un participant', $participant, [], (int) $id);
    }

    public function update(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        if ($this->participants->find($id) === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }

        $result = $this->participantService->update($id, $_POST);
        if (!$result['ok']) {
            if (isset($result['errors']['_404'])) {
                Flight::halt(404, 'Participant introuvable.');
                return;
            }
            $this->renderForm('Modifier un participant', $result['data'] ?? [], $result['errors'] ?? [], $id);
            return;
        }

        Flight::redirect('/participants/' . $id . '?modifie=1');
    }

    public function confirmDelete(string $id): void
    {
        $id = (int) $id;
        $participant = $this->participants->findWithRegistrations($id);
        if ($participant === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }

        PageRenderer::render('participants/confirm_delete', [
            'title' => 'Supprimer un participant',
            'participant' => $participant,
            'hasActiveRegistrations' => $this->participants->hasActiveRegistrations($id),
            'error' => null,
        ]);
    }

    public function destroy(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();
        if (($_POST['confirmed'] ?? '') !== '1') {
            Flight::halt(400, 'La suppression doit être confirmée.');
            return;
        }

        $participant = $this->participants->find($id);
        if ($participant === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }

        $hasActive = $this->participants->hasActiveRegistrations($id);
        $result = $this->participantService->delete($id);

        if (!$result['ok']) {
            PageRenderer::render('participants/confirm_delete', [
                'title' => 'Supprimer un participant',
                'participant' => $participant,
                'hasActiveRegistrations' => $hasActive,
                'error' => $result['error'],
            ]);
            return;
        }

        Flight::redirect('/participants?supprime=1');
    }

    private function renderForm(string $title, array $participant, array $errors, ?int $id = null): void
    {
        PageRenderer::render('participants/form', [
            'title' => $title,
            'participant' => $participant,
            'errors' => $errors,
            'action' => $id === null ? '/participants' : '/participants/' . $id,
        ]);
    }

    private function checkCsrf(): void
    {
        if (!Csrf::verifyCsrf()) {
            Flight::halt(403, 'Requête refusée : jeton CSRF invalide.');
        }
    }

    private function queryParam(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? $default;
        return \is_string($value) || is_numeric($value) ? (string) $value : $default;
    }
}
