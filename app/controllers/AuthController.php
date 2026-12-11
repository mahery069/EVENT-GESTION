<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\helpers\Session;
use app\services\AuthService;
use Flight;

class AuthController
{
    /* ---------- Inscription ---------- */

    public function showRegister(): void
    {
        if (Session::isLoggedIn()) {
            Flight::redirect('/');
            return;
        }
        PageRenderer::render('auth/register', ['title' => 'Inscription', 'errors' => [], 'old' => []]);
    }

    public function register(): void
    {
        $this->checkCsrf();

        $result = AuthService::registerUser($_POST);
        if (!$result['ok']) {
            // On conserve la saisie (sauf les mots de passe)
            PageRenderer::render('auth/register', [
                'title'  => 'Inscription',
                'errors' => $result['errors'],
                'old'    => ['nom' => $_POST['nom'] ?? '', 'email' => $_POST['email'] ?? ''],
            ]);
            return;
        }

        AuthService::sendVerificationEmail($result['user_id']);

        Flight::redirect('/login?inscrit=1'); // POST-redirect-GET
    }

    /* ---------- Connexion ---------- */

    public function showLogin(): void
    {
        if (Session::isLoggedIn()) {
            Flight::redirect('/');
            return;
        }
        PageRenderer::render('auth/login', [
            'title' => 'Connexion',
            'error' => null,
            'old'   => [],
            'info'  => $this->infoFromQuery(),
        ]);
    }

    public function login(): void
    {
        $this->checkCsrf();

        $email  = (string) ($_POST['email'] ?? '');
        $result = AuthService::loginUser($email, (string) ($_POST['mot_de_passe'] ?? ''), $_SERVER['REMOTE_ADDR'] ?? '');

        if (!$result['ok']) {
            PageRenderer::render('auth/login', [
                'title' => 'Connexion',
                'error' => $result['error'],
                'old'   => ['email' => $email],
                'info'  => null,
            ]);
            return;
        }

        $destination = $_SESSION['intended'] ?? '/';
        unset($_SESSION['intended']);
        Flight::redirect($destination);
    }

    /* ---------- Deconnexion (POST + jeton CSRF) ---------- */

    public function logout(): void
    {
        $this->checkCsrf();
        AuthService::logoutUser();
    }

    /* ---------- Mot de passe oublie ---------- */

    public function showForgot(): void
    {
        PageRenderer::render('auth/forgot', ['title' => 'Mot de passe oublie', 'error' => null, 'sent' => false, 'old' => []]);
    }

    public function forgot(): void
    {
        $this->checkCsrf();

        $email  = (string) ($_POST['email'] ?? '');
        $result = AuthService::requestPasswordReset($email, $_SERVER['REMOTE_ADDR'] ?? '');

        PageRenderer::render('auth/forgot', [
            'title' => 'Mot de passe oublie',
            'error' => $result['error'],
            'sent'  => $result['ok'],   // meme message que le compte existe ou non
            'old'   => ['email' => $email],
        ]);
    }

    public function showReset(string $token): void
    {
        if (!AuthService::isResetTokenValid($token)) {
            PageRenderer::render('auth/reset', ['title' => 'Nouveau mot de passe', 'token' => '', 'errors' => ['token' => 'Lien invalide ou expire. Refaites une demande.']]);
            return;
        }
        PageRenderer::render('auth/reset', ['title' => 'Nouveau mot de passe', 'token' => $token, 'errors' => []]);
    }

    public function reset(string $token): void
    {
        $this->checkCsrf();

        $result = AuthService::resetPassword($token, (string) ($_POST['mot_de_passe'] ?? ''), (string) ($_POST['confirmation'] ?? ''));
        if (!$result['ok']) {
            $valide = !isset($result['errors']['token']);
            PageRenderer::render('auth/reset', ['title' => 'Nouveau mot de passe', 'token' => $valide ? $token : '', 'errors' => $result['errors']]);
            return;
        }

        Flight::redirect('/login?reset=1');
    }

    /* ---------- Verification de l'adresse e-mail ---------- */

    public function verifyEmail(string $token): void
    {
        $ok = AuthService::verifyEmailToken($token);
        Flight::redirect($ok ? '/login?verifie=1' : '/login?verif_invalide=1');
    }

    /** Renvoi du lien de verification (utilisateur connecte). */
    public function resendVerification(): void
    {
        $this->checkCsrf();

        $userId = Session::currentUser()['id'] ?? null;
        if ($userId !== null) {
            AuthService::sendVerificationEmail($userId); // ignore si deja verifie
        }

        Flight::redirect('/profile?verification=renvoye');
    }

    /* ---------- Utilitaires ---------- */

    private function checkCsrf(): void
    {
        if (!Csrf::verifyCsrf()) {
            Flight::halt(403, 'Requete refusee : jeton CSRF invalide.');
        }
    }

    private function infoFromQuery(): ?string
    {
        if (!empty($_GET['inscrit'])) {
            return 'Compte cre. Vous pouvez vous connecter.';
        }
        if (!empty($_GET['reset'])) {
            return 'Mot de passe modifie. Vous pouvez vous connecter.';
        }
        if (!empty($_GET['verifie'])) {
            return 'Adresse e-mail verifiee. Vous pouvez vous connecter.';
        }
        if (!empty($_GET['verif_invalide'])) {
            return 'Lien de verification invalide ou expire.';
        }
        return null;
    }
}