<?php

namespace app\services;

use Flight;
use PDO;
use PDOException;

class AuthService
{
    private const MESSAGE_LOGIN = 'E-mail ou mot de passe incorrect.';
    private const MESSAGE_VERROU = 'Trop de tentatives echouees. Reessayez dans 15 minutes.';

    // Limitation des tentatives :
    private const MAX_ECHECS_EMAIL = 5;    // echecs par e-mail
    private const MAX_ECHECS_IP    = 20;   // echecs par adresse IP
    private const FENETRE_MINUTES  = 15;   // duree du comptage et du blocage

    private const RESET_DUREE = '+1 hour';     // validite du lien de reinitialisation
    private const VERIFY_DUREE = '+24 hours';  // validite du lien de verification d'e-mail

    // Limitation des demandes de reinitialisation :
    private const MAX_RESET_EMAIL = 3;    // demandes par e-mail
    private const MAX_RESET_IP    = 10;   // demandes par adresse IP
    private const RESET_FENETRE   = '-1 hour';

    /**
     * Cree un compte avec le rôle « participant » et son profil participant.
     * Retourne ['ok' => bool, 'errors' => [champ => message], 'user_id' => int|null]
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
            $errors['nom'] = 'Le nom est obligatoire (100 caracteres maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if (strlen($password) < 8) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caracteres.';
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

        // 3. Hachage + insertion de l'utilisateur et du participant 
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
     * Connecte un utilisateur
     * Retourne ['ok' => bool, 'error' => string|null]
     */
    public static function loginUser(string $email, string $password, string $ip = ''): array
    {
        $email = strtolower(trim($email));
        $ip    = $ip !== '' ? $ip : ($_SERVER['REMOTE_ADDR'] ?? 'inconnue');

        // Bloque : on refuse sans meme verifier le mot de passe 
        if (self::isLocked($email, $ip)) {
            return ['ok' => false, 'error' => self::MESSAGE_VERROU];
        }

        $stmt = Flight::db()->prepare('SELECT id, nom, mot_de_passe, role, actif FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // On verifie toujours un hash, meme si l'e-mail n'existe pas
        $hash  = $user['mot_de_passe'] ?? '$2y$10$uLdEm3Z64UgymhxmsECJsuDeg.SPDWlFWczrA14D/hStb75Y3Tszm';
        $valid = password_verify($password, $hash);

        if (!$user || !$valid || (int) $user['actif'] !== 1) {
            self::recordFailedAttempt($email, $ip); // compte aussi pour un e-mail inconnu
            return ['ok' => false, 'error' => self::MESSAGE_LOGIN];
        }

        // Succes : on efface les echecs de cet e-mail
        Flight::db()->prepare('DELETE FROM login_attempts WHERE email = ?')->execute([$email]);

        // Nouvel identifiant de session 
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['nom']     = $user['nom'];

        return ['ok' => true, 'error' => null];
    }

    /** Nombre d'echecs recents pour cet e-mail et pour cette adresse IP. */
    public static function countFailedAttempts(string $email, string $ip): array
    {
        $db    = Flight::db();
        $since = '-' . self::FENETRE_MINUTES . ' minutes';

        $byEmail = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE email = ? AND date_creation > datetime('now', ?)");
        $byEmail->execute([strtolower(trim($email)), $since]);

        $byIp = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND date_creation > datetime('now', ?)");
        $byIp->execute([$ip, $since]);

        return ['email' => (int) $byEmail->fetchColumn(), 'ip' => (int) $byIp->fetchColumn()];
    }

    /** Vrai si le seuil d'echecs est atteint pour  e-mail ou IP. */
    public static function isLocked(string $email, string $ip): bool
    {
        $n = self::countFailedAttempts($email, $ip);
        return $n['email'] >= self::MAX_ECHECS_EMAIL || $n['ip'] >= self::MAX_ECHECS_IP;
    }

    private static function recordFailedAttempt(string $email, string $ip): void
    {
        $db = Flight::db();
        $db->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)')->execute([$email, $ip]);
        // Menage : on garde 1 jour d'historique
        $db->exec("DELETE FROM login_attempts WHERE date_creation < datetime('now', '-1 day')");
    }

    /**
     * Vide et detruit la session, puis redirige vers l'accueil.
     */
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

    /**
     * Demande de reinitialisation. Reponse identique que l'e-mail existe ou non
     */
    public static function requestPasswordReset(string $email, string $ip = ''): array
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Adresse e-mail invalide.'];
        }

        $ip = $ip !== '' ? $ip : ($_SERVER['REMOTE_ADDR'] ?? 'inconnue');

        // On compte chaque demande, meme pour une adresse inconnue
        self::recordResetAttempt($email, $ip);

        // Au-dela du quota on reponds sans rien envoyer : meme message qu'une demande normale
        if (self::isResetLimited($email, $ip)) {
            return ['ok' => true, 'error' => null];
        }

        $db   = Flight::db();
        $stmt = $db->prepare('SELECT id, nom FROM users WHERE email = ? AND actif = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $token = bin2hex(random_bytes(32));   
            $hash  = hash('sha256', $token);      // seul le hachage est stocke

            $db->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['id']]);
            $db->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, datetime('now', ?))")
               ->execute([$user['id'], $hash, self::RESET_DUREE]);

            $lien = rtrim((string) Flight::get('app.url'), '/') . '/reset-password/' . $token;
            self::sendMail(
                $email,
                'Reinitialisation de votre mot de passe',
                "Bonjour {$user['nom']},\n\nPour choisir un nouveau mot de passe (lien valable 1 heure) :\n$lien\n\n"
                . "Si vous n'etes pas à l'origine de cette demande, ignorez ce message."
            );
        }

        return ['ok' => true, 'error' => null];
    }

    /** Vrai si le jeton existe, n'est pas expire. */
    public static function isResetTokenValid(string $token): bool
    {
        return self::findResetRow($token) !== null;
    }

  
    public static function resetPassword(string $token, string $password, string $confirm): array
    {
        $row = self::findResetRow($token);
        if (!$row) {
            return ['ok' => false, 'errors' => ['token' => 'Lien invalide ou expire. Refaites une demande.']];
        }

        if (strlen($password) < 8) {
            return ['ok' => false, 'errors' => ['mot_de_passe' => 'Le mot de passe doit contenir au moins 8 caracteres.']];
        }
        if ($password !== $confirm) {
            return ['ok' => false, 'errors' => ['confirmation' => 'Les mots de passe ne correspondent pas.']];
        }

        $db = Flight::db();
        $db->beginTransaction();
        $db->prepare('UPDATE users SET mot_de_passe = ? WHERE id = ?')
           ->execute([password_hash($password, PASSWORD_DEFAULT), $row['user_id']]);
        $db->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$row['user_id']]); // jeton à usage unique
        $db->commit();

        return ['ok' => true, 'errors' => []];
    }

    /**
     * Envoie le lien de verification d'adresse e-mail apres l'inscription.
     * Meme logique que la reinitialisation : jeton aleatoire, seul le haché est stocke.
     */
    public static function sendVerificationEmail(int $userId): void
    {
        $db   = Flight::db();
        $stmt = $db->prepare('SELECT id, nom, email, email_verified_at FROM users WHERE id = ? AND actif = 1');
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || $user['email_verified_at'] !== null) {
            return; // compte inexistant ou deja verifie : rien a faire
        }

        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);

        $db->prepare("DELETE FROM email_verification_tokens WHERE user_id = ? AND type = 'verify'")
           ->execute([$userId]);
        $db->prepare("INSERT INTO email_verification_tokens (user_id, token_hash, type, expires_at) VALUES (?, ?, 'verify', datetime('now', ?))")
           ->execute([$userId, $hash, self::VERIFY_DUREE]);

        $lien = rtrim((string) Flight::get('app.url'), '/') . '/verify-email/' . $token;
        self::sendMail(
            $user['email'],
            'Verification de votre adresse e-mail',
            "Bonjour {$user['nom']},\n\nConfirmez votre adresse e-mail (lien valable 24 heures) :\n$lien\n\n"
            . "Si vous n'etes pas à l'origine de cette inscription, ignorez ce message."
        );
    }

    /**
     * Verifie un jeton de verification. Jeton a usage unique.
     * Retourne true si l'adresse (ou le changement d'adresse) est confirmee.
     */
    public static function verifyEmailToken(string $token): bool
    {
        if (!ctype_xdigit($token) || strlen($token) !== 64) {
            return false;
        }

        $db   = Flight::db();
        $stmt = $db->prepare("SELECT id, user_id, type, new_email FROM email_verification_tokens WHERE token_hash = ? AND expires_at > datetime('now')");
        $stmt->execute([hash('sha256', $token)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;
        }

        $db->beginTransaction();
        try {
            if ($row['type'] === 'email_change' && $row['new_email']) {
                $newEmail = strtolower(trim($row['new_email']));
                $db->prepare("UPDATE users SET email = ?, email_verified_at = datetime('now') WHERE id = ?")
                   ->execute([$newEmail, $row['user_id']]);
                $db->prepare('UPDATE participants SET email = ? WHERE user_id = ?')
                   ->execute([$newEmail, $row['user_id']]);
            } else {
                $db->prepare("UPDATE users SET email_verified_at = datetime('now') WHERE id = ?")
                   ->execute([$row['user_id']]);
            }
            $db->prepare('DELETE FROM email_verification_tokens WHERE id = ?')->execute([$row['id']]);
            $db->commit();
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            // Nouvelle adresse deja prise entre-temps : on refuse le changement
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }

        return true;
    }

    /** Vrai si l'adresse e-mail du compte est verifiee. */
    public static function isEmailVerified(int $userId): bool
    {
        $stmt = Flight::db()->prepare('SELECT email_verified_at FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $value = $stmt->fetchColumn();
        return $value !== false && $value !== null;
    }

    /**
     * Demande de changement d'adresse e-mail : envoie un lien de confirmation
     * a la NOUVELLE adresse. L'ancienne reste active tant que le lien n'est pas utilise.
     * Retourne ['ok' => bool, 'errors' => [champ => message]].
     */
    public static function requestEmailChange(int $userId, string $newEmail): array
    {
        $newEmail = strtolower(trim($newEmail));
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'errors' => ['email' => 'Adresse e-mail invalide.']];
        }

        $db = Flight::db();

        // La nouvelle adresse ne doit etre prise par aucun autre compte
        $stmt = $db->prepare('SELECT 1 FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$newEmail, $userId]);
        if ($stmt->fetchColumn()) {
            return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est deja utilise.']];
        }
        $stmt = $db->prepare('SELECT 1 FROM participants WHERE email = ? AND (user_id IS NULL OR user_id != ?)');
        $stmt->execute([$newEmail, $userId]);
        if ($stmt->fetchColumn()) {
            return ['ok' => false, 'errors' => ['email' => 'Cet e-mail est deja utilise.']];
        }

        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);

        $db->prepare("DELETE FROM email_verification_tokens WHERE user_id = ? AND type = 'email_change'")
           ->execute([$userId]);
        $db->prepare("INSERT INTO email_verification_tokens (user_id, token_hash, type, new_email, expires_at) VALUES (?, ?, 'email_change', ?, datetime('now', ?))")
           ->execute([$userId, $hash, $newEmail, self::VERIFY_DUREE]);

        $lien = rtrim((string) Flight::get('app.url'), '/') . '/verify-email/' . $token;
        self::sendMail(
            $newEmail,
            'Confirmation de votre nouvelle adresse e-mail',
            "Bonjour,\n\nVous avez demande a remplacer l'adresse e-mail de votre compte EventManager.\n\n"
            . "Confirmez ce changement (lien valable 24 heures) :\n$lien\n\n"
            . "Tant que vous ne cliquez pas, votre ancienne adresse reste active.\n"
            . "Si vous n'etes pas à l'origine de cette demande, ignorez ce message."
        );

        return ['ok' => true, 'errors' => []];
    }

    private static function findResetRow(string $token): ?array
    {
        if (!ctype_xdigit($token) || strlen($token) !== 64) {
            return null;
        }
        $stmt = Flight::db()->prepare("SELECT user_id FROM password_resets WHERE token_hash = ? AND expires_at > datetime('now')");
        $stmt->execute([hash('sha256', $token)]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Enregistre une demande de reinitialisation pour le quota. */
    private static function recordResetAttempt(string $email, string $ip): void
    {
        $db = Flight::db();
        $db->prepare('INSERT INTO password_reset_attempts (email, ip_address) VALUES (?, ?)')->execute([$email, $ip]);
        // Menage : on garde 1 jour d'historique
        $db->exec("DELETE FROM password_reset_attempts WHERE date_creation < datetime('now', '-1 day')");
    }

    /** Vrai si le quota de demandes est atteint pour cet e-mail ou cette IP. */
    private static function isResetLimited(string $email, string $ip): bool
    {
        $db = Flight::db();

        $stmt = $db->prepare("SELECT COUNT(*) FROM password_reset_attempts WHERE email = ? AND date_creation > datetime('now', ?)");
        $stmt->execute([$email, self::RESET_FENETRE]);
        $byEmail = (int) $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM password_reset_attempts WHERE ip_address = ? AND date_creation > datetime('now', ?)");
        $stmt->execute([$ip, self::RESET_FENETRE]);
        $byIp = (int) $stmt->fetchColumn();

        return $byEmail > self::MAX_RESET_EMAIL || $byIp > self::MAX_RESET_IP;
    }

    /**
     * Envoi d'e-mail. En developpement
     * le message est toujours ecrit dans app/log/mails.log 
     */
    private static function sendMail(string $to, string $sujet, string $corps): void
    {
        $dir = __DIR__ . '/../log';
        if (is_dir($dir)) {
            file_put_contents(
                $dir . '/mails.log',
                '[' . date('Y-m-d H:i:s') . "] À : $to\nSujet : $sujet\n$corps\n" . str_repeat('-', 40) . "\n",
                FILE_APPEND | LOCK_EX
            );
        }
        @mail($to, '=?UTF-8?B?' . base64_encode($sujet) . '?=', $corps, "Content-Type: text/plain; charset=UTF-8\r\n");
    }
}