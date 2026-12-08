<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\services\AuditService;
use Flight;
use PDO;
use PDOException;

class CategoryController
{
    public function index(): void
    {
        $this->renderCategories();
    }

    public function store(): void
    {
        $this->checkCsrf();

        $nom = $this->validatedName();
        if ($nom === null) {
            $this->renderCategories('Le nom de la catégorie est obligatoire et ne doit pas dépasser 100 caractères.');
            return;
        }

        try {
            $db = Flight::db();
            $db->prepare('INSERT INTO categories (nom) VALUES (?)')->execute([$nom]);
        } catch (PDOException $e) {
            if ($this->isDuplicateName($e)) {
                $this->renderCategories('Une catégorie porte déjà ce nom.');
                return;
            }
            throw $e;
        }

        AuditService::logAction('create', 'category', (int) $db->lastInsertId(), ['fields' => ['nom']]);
        Flight::redirect('/admin/categories?cree=1');
    }

    public function update(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        $nom = $this->validatedName();
        if ($nom === null) {
            $this->renderCategories('Le nom de la catégorie est obligatoire et ne doit pas dépasser 100 caractères.');
            return;
        }

        $db = Flight::db();
        if (!$this->categoryExists($id)) {
            Flight::halt(404, 'Catégorie introuvable.');
            return;
        }

        try {
            $db->prepare('UPDATE categories SET nom = ? WHERE id = ?')->execute([$nom, $id]);
        } catch (PDOException $e) {
            if ($this->isDuplicateName($e)) {
                $this->renderCategories('Une catégorie porte déjà ce nom.');
                return;
            }
            throw $e;
        }

        AuditService::logAction('update', 'category', $id, ['fields' => ['nom']]);
        Flight::redirect('/admin/categories?modifiee=1');
    }

    public function destroy(string $id): void
    {
        $id = (int) $id;
        $this->checkCsrf();

        $db = Flight::db();
        if (!$this->categoryExists($id)) {
            Flight::halt(404, 'Catégorie introuvable.');
            return;
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM events WHERE category_id = ?');
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            $this->renderCategories('Impossible de supprimer cette catégorie : elle est utilisée par un événement.');
            return;
        }

        try {
            $db->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        } catch (PDOException $e) {
            if ($this->isForeignKeyViolation($e)) {
                $this->renderCategories('Impossible de supprimer cette catégorie : elle est utilisée par un événement.');
                return;
            }
            throw $e;
        }

        AuditService::logAction('delete', 'category', $id);
        Flight::redirect('/admin/categories?supprimee=1');
    }

    private function renderCategories(?string $error = null): void
    {
        $categories = Flight::db()->query(
            'SELECT c.id, c.nom, COUNT(e.id) AS evenements
             FROM categories c
             LEFT JOIN events e ON e.category_id = c.id
             GROUP BY c.id, c.nom
             ORDER BY c.nom'
        )->fetchAll(PDO::FETCH_ASSOC);

        PageRenderer::render('admin/categories', [
            'title' => 'Gérer les catégories',
            'categories' => $categories,
            'error' => $error,
            'message' => $this->messageFromQuery(),
        ]);
    }

    private function validatedName(): ?string
    {
        $nom = $_POST['nom'] ?? null;
        if (!\is_string($nom)) {
            return null;
        }
        $nom = trim($nom);

        return $nom !== '' && mb_strlen($nom) <= 100 ? $nom : null;
    }

    private function categoryExists(int $id): bool
    {
        $stmt = Flight::db()->prepare('SELECT 1 FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    private function isDuplicateName(PDOException $e): bool
    {
        $message = strtolower($e->getMessage());
        return $e->getCode() === '23000'
            || (str_contains($message, 'unique constraint failed') && str_contains($message, 'categories.nom'));
    }

    private function isForeignKeyViolation(PDOException $e): bool
    {
        return str_contains(strtolower($e->getMessage()), 'foreign key constraint failed');
    }

    private function checkCsrf(): void
    {
        if (!Csrf::verifyCsrf()) {
            Flight::halt(403, 'Requête refusée : jeton CSRF invalide.');
        }
    }

    private function messageFromQuery(): ?string
    {
        if (isset($_GET['cree'])) {
            return 'La catégorie a été créée.';
        }
        if (isset($_GET['modifiee'])) {
            return 'La catégorie a été modifiée.';
        }
        if (isset($_GET['supprimee'])) {
            return 'La catégorie a été supprimée.';
        }
        return null;
    }
}
