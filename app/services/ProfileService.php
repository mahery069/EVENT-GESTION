<?php

namespace app\services;

use Flight;
use PDO;
use PDOException;

class ProfileService
{
    public static function getProfile(int $userId): ?array
    {
        $db = Flight::db();
        $stmt = $db->prepare('SELECT id, nom, email, email_verified_at FROM users WHERE id = ? AND actif = 1');
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$profile) {
            return null;
        }

        // Changement d'adresse en attente de confirmation
        $stmt = $db->prepare("SELECT new_email FROM email_verification_tokens WHERE user_id = ? AND type = 'email_change' AND expires_at > datetime('now') ORDER BY id DESC LIMIT 1");
        $stmt->execute([$userId]);
        $profile['pending_email'] = $stmt->fetchColumn() ?: null;
        $profile['email_verified'] = $profile['email_verified_at'] !== null;

        return $profile;
    }

    /**
     * Met a jour uniquement le nom et l'e-mail du compte.
     * Retourne ['ok' => bool, 'errors' => [champ => message]].
     */
    public static function updateProfile(int $userId, array $data): array
    {
        $allowed = array_intersect_key($data, ['nom' => true, 'email' => true]);
        $nom = trim((string) ($allowed['nom'] ?? ''));
        $email = strtolower(trim((string) ($allowed['email'] ?? '')));
        $errors = [];

        if ($nom === '' || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom est obligatoire (100 caracteres maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        $db = Flight::db();

        // Adresse actuelle : un changement d'e-mail passe par une double verification
        $stmt = $db->prepare('SELECT email FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $currentEmail = strtolower((string) $stmt->fetchColumn());
        $emailChanged = $email !== $currentEmail;

        if ($emailChanged) {
            $stmt = $db->prepare('SELECT 1 FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetchColumn()) {
                return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est deja utilise.']];
            }

            $stmt = $db->prepare('SELECT 1 FROM participants WHERE email = ? AND (user_id IS NULL OR user_id != ?)');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetchColumn()) {
                return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est deja utilise.']];
            }
        }

        try {
            $db->beginTransaction();
            $db->prepare('UPDATE users SET nom = ? WHERE id = ?')
               ->execute([$nom, $userId]);
            $db->prepare('UPDATE participants SET nom = ? WHERE user_id = ?')
               ->execute([$nom, $userId]);
            if (!$emailChanged) {
                $db->prepare('UPDATE users SET email = ? WHERE id = ?')
                   ->execute([$email, $userId]);
                $db->prepare('UPDATE participants SET email = ? WHERE user_id = ?')
                   ->execute([$email, $userId]);
            }
            $db->commit();
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            if ($e->getCode() === '23000') {
                return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est deja utilise.']];
            }
            throw $e;
        }

        $_SESSION['nom'] = $nom;

        // Nouvelle adresse : on envoie le lien de confirmation, l'ancienne reste active
        if ($emailChanged) {
            AuthService::requestEmailChange($userId, $email);
            return ['ok' => true, 'errors' => [], 'email_change_pending' => true];
        }

        return ['ok' => true, 'errors' => []];
    }

    /**
     * Preferences de l'utilisateur (langue, notifications).
     * Retourne les valeurs par defaut si aucune ligne n'existe encore.
     */
    public static function getPreferences(int $userId): array
    {
        $stmt = Flight::db()->prepare('SELECT langue, notifications FROM user_preferences WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return ['langue' => 'fr', 'notifications' => 1];
        }
        return [
            'langue' => $row['langue'],
            'notifications' => (int) $row['notifications'],
        ];
    }

    /**
     * Enregistre les preferences cote serveur (une ligne par utilisateur).
     * La langue est aussi mise en session pour etre effective immediatement.
     */
    public static function savePreferences(int $userId, array $data): void
    {
        $langue = ($data['langue'] ?? 'fr') === 'en' ? 'en' : 'fr';
        $notifications = !empty($data['notifications']) ? 1 : 0;

        Flight::db()->prepare(
            "INSERT INTO user_preferences (user_id, langue, notifications) VALUES (?, ?, ?)
             ON CONFLICT(user_id) DO UPDATE SET langue = excluded.langue, notifications = excluded.notifications"
        )->execute([$userId, $langue, $notifications]);

        $_SESSION['langue'] = $langue;
    }

    /**
     * Change le mot de passe apres verification de l'ancien et renouvelle la session.
     * Retourne ['ok' => bool, 'errors' => [champ => message]].
     */
    public static function changePassword(
        int $userId,
        string $currentPassword,
        string $newPassword,
        string $confirmation
    ): array {
        $stmt = Flight::db()->prepare('SELECT mot_de_passe FROM users WHERE id = ? AND actif = 1');
        $stmt->execute([$userId]);
        $hash = $stmt->fetchColumn();

        if (!\is_string($hash) || !password_verify($currentPassword, $hash)) {
            return ['ok' => false, 'errors' => ['ancien_mot_de_passe' => 'Ancien mot de passe incorrect.']];
        }
        if (\strlen($newPassword) < 8) {
            return ['ok' => false, 'errors' => ['mot_de_passe' => 'Le mot de passe doit contenir au moins 8 caracteres.']];
        }
        if ($newPassword !== $confirmation) {
            return ['ok' => false, 'errors' => ['confirmation' => 'Les mots de passe ne correspondent pas.']];
        }
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new \RuntimeException('La session doit etre active pour changer le mot de passe.');
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            $db->prepare('UPDATE users SET mot_de_passe = ? WHERE id = ?')
               ->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
            if (!session_regenerate_id(true)) {
                throw new \RuntimeException('Impossible de renouveler la session apres le changement de mot de passe.');
            }
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        return ['ok' => true, 'errors' => []];
    }
}