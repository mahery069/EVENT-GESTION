<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\repositories\ParticipantRepository;
use app\services\AuditService;
use Flight;
use PDOException;

class ParticipantController
{
    private ParticipantRepository $participants;

    public function __construct()
    {
        $this->participants = new ParticipantRepository(Flight::db());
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
        $id = (int) $id;
        $participant = $this->participants->findWithRegistrations($id);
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
        $validated = $this->validateParticipant($_POST);
        if ($validated['errors']) {
            $this->renderForm('Créer un participant', $validated['data'], $validated['errors']);
            return;
        }

        try {
            $id = $this->participants->create($validated['data']);
        } catch (PDOException $e) {
            if ($this->isDuplicateEmail($e)) {
                $this->renderForm('Créer un participant', $validated['data'], ['email' => 'Cette adresse e-mail est déjà utilisée.']);
                return;
            }
            throw $e;
        }

        AuditService::logAction('create', 'participant', $id, ['fields' => array_keys($validated['data'])]);
        Flight::redirect('/participants/' . $id . '?cree=1');
    }

    public function edit(string $id): void
    {
        $id = (int) $id;
        $participant = $this->participants->find($id);
        if ($participant === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }
        $this->renderForm('Modifier un participant', $participant, [], $id);
    }

    public function update(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        $existing = $this->participants->find($id);
        if ($existing === null) {
            Flight::halt(404, 'Participant introuvable.');
            return;
        }

        $validated = $this->validateParticipant($_POST, $id);
        if ($validated['errors']) {
            $this->renderForm('Modifier un participant', $validated['data'], $validated['errors'], $id);
            return;
        }

        try {
            if (!$this->participants->update($id, $validated['data'])) {
                Flight::halt(404, 'Participant introuvable.');
                return;
            }
        } catch (PDOException $e) {
            if ($this->isDuplicateEmail($e)) {
                $this->renderForm('Modifier un participant', $validated['data'], ['email' => 'Cette adresse e-mail est déjà utilisée.'], $id);
                return;
            }
            throw $e;
        }

        AuditService::logAction('update', 'participant', $id, ['fields' => array_keys($validated['data'])]);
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
        if ($this->participants->hasActiveRegistrations($id)) {
            PageRenderer::render('participants/confirm_delete', [
                'title' => 'Supprimer un participant',
                'participant' => $participant,
                'hasActiveRegistrations' => true,
                'error' => 'Suppression refusée : ce participant a des inscriptions non annulées.',
            ]);
            return;
        }
        if (!$this->participants->softDelete($id)) {
            Flight::halt(409, 'Le participant n’a pas pu être supprimé. Vérifiez ses inscriptions.');
            return;
        }

        AuditService::logAction('delete', 'participant', $id, ['mode' => 'soft_delete']);
        Flight::redirect('/participants?supprime=1');
    }

    private function validateParticipant(array $data, ?int $participantId = null): array
    {
        $nom = isset($data['nom']) && \is_string($data['nom']) ? trim($data['nom']) : '';
        $email = isset($data['email']) && \is_string($data['email'])
            ? strtolower(trim($data['email']))
            : '';
        $telephone = isset($data['telephone']) && \is_string($data['telephone'])
            ? trim($data['telephone'])
            : '';
        $errors = [];

        if ($nom === '' || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } else {
            $existing = $participantId === null ? null : $this->participants->find($participantId);
            $userIdToIgnore = $existing && $existing['user_id'] !== null ? (int) $existing['user_id'] : null;
            if (!$this->participants->isEmailAvailable($email, $participantId, $userIdToIgnore)) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
        if (mb_strlen($telephone) > 30 || ($telephone !== '' && !preg_match('/^[0-9+().\s-]+$/', $telephone))) {
            $errors['telephone'] = 'Le numéro de téléphone contient un format invalide.';
        }

        return [
            'errors' => $errors,
            'data' => ['nom' => $nom, 'email' => $email, 'telephone' => $telephone !== '' ? $telephone : null],
        ];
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

    private function isDuplicateEmail(PDOException $e): bool
    {
        $message = strtolower($e->getMessage());
        return $e->getCode() === '23000'
            || (str_contains($message, 'unique constraint failed')
                && (str_contains($message, 'participants.email') || str_contains($message, 'users.email')));
    }
}
