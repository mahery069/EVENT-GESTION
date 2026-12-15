<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\models\Category;
use app\services\AuditService;
use Flight;
use PDOException;

/**
 * Controleur categories : gere uniquement la requete HTTP.
 * Regles metier -> modele Category, audit -> AuditService.
 */
class CategoryController
{
    private Category $categories;

    public function __construct()
    {
        $this->categories = new Category(Flight::db());
    }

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
            $id = $this->categories->create($nom);
        } catch (PDOException $e) {
            if ($this->isDuplicateName($e)) {
                $this->renderCategories('Une catégorie porte déjà ce nom.');
                return;
            }
            throw $e;
        }

        AuditService::logAction('create', 'category', $id, ['fields' => ['nom']]);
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
        if (!$this->categories->exists($id)) {
            Flight::halt(404, 'Catégorie introuvable.');
            return;
        }

        try {
            $this->categories->update($id, $nom);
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

        if (!$this->categories->exists($id)) {
            Flight::halt(404, 'Catégorie introuvable.');
            return;
        }

        // Le modele refuse la suppression si la categorie est utilisee
        try {
            if (!$this->categories->delete($id)) {
                $this->renderCategories('Impossible de supprimer cette catégorie : elle est utilisée par un événement.');
                return;
            }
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
        PageRenderer::render('admin/categories', [
            'title' => 'Gérer les catégories',
            'categories' => $this->categories->allWithEventCounts(),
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
