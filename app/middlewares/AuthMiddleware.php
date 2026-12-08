<?php

namespace app\middlewares;

use Flight;

class AuthMiddleware
{
    /** Appele par Flight avant la route  */
    public function before(array $params): ?bool
    {
        return self::requireLogin() ? null : false;
    }

   
    public static function requireLogin(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            $stmt = Flight::db()->prepare('SELECT nom, role, actif FROM users WHERE id = ?');
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($user && (int) $user['actif'] === 1) {
                $_SESSION['role'] = $user['role'];
                $_SESSION['nom']  = $user['nom'];
                return true;
            }

            // Compte supprime ou desactive : on ferme la session
            unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['nom']);
        }

        // On retient la page demandee (GET uniquement) pour y revenir apres la connexion
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && $uri[0] === '/' && !str_starts_with($uri, '//')) {
            $_SESSION['intended'] = $uri;
        }

        // La redirection est envoyee : on arrête ici pour que la route protegee ne s'execute jamais
        Flight::redirect('/login');
        exit;
    }
}