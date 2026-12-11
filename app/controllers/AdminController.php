<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\Pagination;
use app\helpers\PageRenderer;
use app\helpers\Session;
use app\services\AuditService;
use Flight;
use PDO;

class AdminController
{
    private const ROLES = ['participant', 'organisateur', 'responsable', 'administrateur'];

    public function listUsers(): void
    {
        $this->renderUsers();
    }

    public function updateUserRole(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        $role = $_POST['role'] ?? null;
        if (!\is_string($role) || !\in_array($role, self::ROLES, true)) {
            $this->renderUsers('Le rôle sélectionné est invalide.');
            return;
        }

        if ($id === Session::currentUser()['id']) {
            $this->renderUsers('Vous ne pouvez pas modifier votre propre rôle.');
            return;
        }

        $db = Flight::db();
        $stmt = $db->prepare('SELECT role, actif FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            Flight::halt(404, 'Compte introuvable.');
            return;
        }

        if ((int) $user['actif'] === 1 && $user['role'] === 'administrateur'
            && $role !== 'administrateur' && $this->activeAdministratorCount() <= 1) {
            $this->renderUsers('Impossible de retirer le dernier compte administrateur actif.');
            return;
        }

        $db->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
        AuditService::logAction('update', 'user', $id, ['field' => 'role', 'from' => $user['role'], 'to' => $role]);
        Flight::redirect('/admin/users?role=modifie');
    }

    public function disableUser(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        if ($id === Session::currentUser()['id']) {
            $this->renderUsers('Vous ne pouvez pas désactiver votre propre compte.');
            return;
        }

        $db = Flight::db();
        $stmt = $db->prepare('SELECT role, actif FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            Flight::halt(404, 'Compte introuvable.');
            return;
        }
        if ((int) $user['actif'] !== 1) {
            Flight::redirect('/admin/users?deja_desactive=1');
            return;
        }
        if ($user['role'] === 'administrateur' && $this->activeAdministratorCount() <= 1) {
            $this->renderUsers('Impossible de désactiver le dernier compte administrateur actif.');
            return;
        }

        $db->prepare('UPDATE users SET actif = 0 WHERE id = ?')->execute([$id]);
        AuditService::logAction('disable', 'user', $id, ['field' => 'actif', 'to' => 0]);
        Flight::redirect('/admin/users?desactive=1');
    }

    /**
     * Journal des actions sensibles : pagination + filtres action / utilisateur / dates.
     */
    public function journal(): void
    {
        $perPage = 20;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $action   = trim((string) ($_GET['action'] ?? ''));
        $userId   = (int) ($_GET['user_id'] ?? 0);
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo   = trim((string) ($_GET['date_to'] ?? ''));

        $where  = '1=1';
        $params = [];
        if ($action !== '') {
            $where .= ' AND a.action = ?';
            $params[] = $action;
        }
        if ($userId > 0) {
            $where .= ' AND a.user_id = ?';
            $params[] = $userId;
        }
        if ($dateFrom !== '') {
            $where .= " AND date(a.date_creation) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where .= " AND date(a.date_creation) <= ?";
            $params[] = $dateTo;
        }

        $db = Flight::db();

        $stmt = $db->prepare("SELECT COUNT(*) FROM audit_logs a WHERE $where");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $pagination = Pagination::paginate($total, $page, $perPage);

        $sql = "SELECT a.*, u.nom AS user_nom, u.email AS user_email
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE $where
                ORDER BY a.date_creation DESC, a.id DESC
                LIMIT ? OFFSET ?";
        $stmt = $db->prepare($sql);
        $i = 1;
        foreach ($params as $value) {
            $stmt->bindValue($i++, $value);
        }
        $stmt->bindValue($i++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($i++, $pagination['offset'], PDO::PARAM_INT);
        $stmt->execute();
        $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $filters = array_filter([
            'action'    => $action,
            'user_id'   => $userId > 0 ? $userId : null,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ], fn($v) => $v !== null && $v !== '');

        PageRenderer::render('admin/journal', [
            'title'      => 'Journal des actions',
            'entries'    => $entries,
            'pagination' => $pagination,
            'links'      => Pagination::generateLinks($pagination, '/admin/journal', $filters),
            'actions'    => $db->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll(PDO::FETCH_COLUMN),
            'users'      => $db->query('SELECT id, nom FROM users ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC),
            'filters'    => $filters,
        ]);
    }

    private function renderUsers(?string $error = null): void
    {
        $users = Flight::db()->query(
            'SELECT id, nom, email, role, actif, date_creation FROM users ORDER BY id'
        )->fetchAll(PDO::FETCH_ASSOC);

        PageRenderer::render('admin/users', [
            'title' => 'Gérer les comptes',
            'users' => $users,
            'roles' => self::ROLES,
            'currentUserId' => Session::currentUser()['id'],
            'error' => $error,
            'message' => $this->messageFromQuery(),
        ]);
    }

    private function activeAdministratorCount(): int
    {
        return (int) Flight::db()->query(
            "SELECT COUNT(*) FROM users WHERE role = 'administrateur' AND actif = 1"
        )->fetchColumn();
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
