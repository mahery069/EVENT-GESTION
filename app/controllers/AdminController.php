<?php

namespace app\controllers;

use app\helpers\Csrf;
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
