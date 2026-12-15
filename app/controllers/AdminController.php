<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\Pagination;
use app\helpers\PageRenderer;
use app\helpers\Session;
use app\models\AuditLog;
use app\services\UserService;
use Flight;

/**
 * Controleur admin : gere uniquement la requete HTTP.
 * Regles metier -> UserService, acces donnees -> models.
 */
class AdminController
{
    private UserService $userService;
    private AuditLog $auditLog;

    public function __construct()
    {
        $db = Flight::db();
        $this->userService = new UserService($db);
        $this->auditLog = new AuditLog($db);
    }

    public function listUsers(): void
    {
        $this->renderUsers();
    }

    public function updateUserRole(string $id): void
    {
        $this->checkCsrf();

        $role = $_POST['role'] ?? null;
        $result = $this->userService->changeRole((int) $id, \is_string($role) ? $role : '', Session::currentUser()['id']);

        if (!$result['ok']) {
            if ($result['error'] === 'not_found') {
                Flight::halt(404, 'Compte introuvable.');
                return;
            }
            $this->renderUsers($result['error']);
            return;
        }

        Flight::redirect('/admin/users?role=modifie');
    }

    public function disableUser(string $id): void
    {
        $this->checkCsrf();

        $result = $this->userService->disable((int) $id, Session::currentUser()['id']);

        if (!empty($result['already'])) {
            Flight::redirect('/admin/users?deja_desactive=1');
            return;
        }
        if (!$result['ok']) {
            if ($result['error'] === 'not_found') {
                Flight::halt(404, 'Compte introuvable.');
                return;
            }
            $this->renderUsers($result['error']);
            return;
        }

        Flight::redirect('/admin/users?desactive=1');
    }

    /**
     * Journal des actions sensibles : pagination + filtres action / utilisateur / dates.
     */
    public function journal(): void
    {
        $perPage = 20;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filters = array_filter([
            'action'    => trim((string) ($_GET['action'] ?? '')),
            'user_id'   => (int) ($_GET['user_id'] ?? 0) ?: null,
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ], fn($v) => $v !== null && $v !== '');

        $result = $this->auditLog->search($filters, $page, $perPage);
        $pagination = Pagination::paginate($result['total'], $page, $perPage);

        PageRenderer::render('admin/journal', [
            'title'      => 'Journal des actions',
            'entries'    => $result['entries'],
            'pagination' => $pagination,
            'links'      => Pagination::generateLinks($pagination, '/admin/journal', $filters),
            'actions'    => $this->auditLog->distinctActions(),
            'users'      => $this->auditLog->allUsers(),
            'filters'    => $filters,
        ]);
    }

    private function renderUsers(?string $error = null): void
    {
        PageRenderer::render('admin/users', [
            'title' => 'Gérer les comptes',
            'users' => $this->userService->listUsers(),
            'roles' => UserService::ROLES,
            'currentUserId' => Session::currentUser()['id'],
            'error' => $error,
            'message' => $this->messageFromQuery(),
        ]);
    }

    private function checkCsrf(): void
    {
        if (!Csrf::verifyCsrf()) {
            Flight::halt(403, 'Requête refusée : jeton CSRF invalide.');
        }
    }

    private function messageFromQuery(): ?string
    {
        if (isset($_GET['role'])) {
            return 'Le rôle du compte a été modifié.';
        }
        if (isset($_GET['desactive'])) {
            return 'Le compte a été désactivé.';
        }
        if (isset($_GET['deja_desactive'])) {
            return 'Ce compte est déjà désactivé.';
        }
        return null;
    }
}
