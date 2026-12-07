<?php

namespace app\services;

use Flight;
use PDO;
use PDOException;

class AuthService
{
    private const MESSAGE_LOGIN = 'E-mail ou mot de passe incorrect.';

    /**
     * Cree un compte avec le rôle « participant » et son profil participant.
     */
    public static function registerUser(array $data): array
    {
        $nom      = trim($data['nom'] ?? '');
        $email    = strtolower(trim($data['email'] ?? ''));
        $password = (string) ($data['mot_de_passe'] ?? '');
        $confirm  = (string) ($data['confirmation'] ?? '');

        // 1. Validation des champs
        $errors = [];
        if ($nom === '' || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if (strlen($password) < 8) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($password !== $confirm) {
            $errors['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors, 'user_id' => null];
        }

        $db = Flight::db();

        // 2. Unicite de e-mail
        $stmt = $db->prepare('SELECT 1 FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetchColumn()) {
            return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est dejà utilise.'], 'user_id' => null];
        }

        // 3. Hachage + insertion de l'utilisateur et du participant (une seule transaction)
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $db->beginTransaction();

            $db->prepare('INSERT INTO users (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)')
               ->execute([$nom, $email, $hash, 'participant']);
            $userId = (int) $db->lastInsertId();

            $db->prepare('INSERT INTO participants (user_id, nom, email) VALUES (?, ?, ?)')
               ->execute([$userId, $nom, $email]);

            $db->commit();
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            // Deux inscriptions simultanees avec le meme e-mail : la contrainte UNIQUE tranche
            if ($e->getCode() === '23000') {
                return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est dejà utilise.'], 'user_id' => null];
            }
            throw $e;
        }

        return ['ok' => true, 'errors' => [], 'user_id' => $userId];
    }

    /**
     * Connecte un utilisateur. Meme message pour e-mail inconnu et mot de passe faux.
     * Retourne ['ok' => bool, 'error' => string|null]
     */
    public static function loginUser(string $email, string $password): array
    {
        $email = strtolower(trim($email));

        $stmt = Flight::db()->prepare('SELECT id, nom, mot_de_passe, role, actif FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // On verifie toujours un hash, meme si l'e-mail n'existe pas (temps de reponse comparable)
        $hash  = $user['mot_de_passe'] ?? '$2y$10$uLdEm3Z64UgymhxmsECJsuDeg.SPDWlFWczrA14D/hStb75Y3Tszm';
        $valid = password_verify($password, $hash);

        if (!$user || !$valid || (int) $user['actif'] !== 1) {
            return ['ok' => false, 'error' => self::MESSAGE_LOGIN];
        }

        // Nouvel identifiant de session : empeche la fixation de session
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['nom']     = $user['nom'];

        return ['ok' => true, 'error' => null];
    }


      public static function logoutUser(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        Flight::redirect('/');
    }
}
  
