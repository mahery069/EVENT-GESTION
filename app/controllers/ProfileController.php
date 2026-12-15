<?php

namespace app\controllers;

use app\helpers\Csrf;
use app\helpers\PageRenderer;
use app\helpers\Session;
use app\services\ProfileService;
use Flight;

class ProfileController
{
    public function showProfile(): void
    {
        $profile = ProfileService::getProfile(Session::currentUser()['id']);
        if ($profile === null) {
            Flight::halt(404, 'Profil introuvable.');
            return;
        }

        PageRenderer::render('profile', [
            'title' => 'Mon profil',
            'profile' => $profile,
            'profileErrors' => [],
            'passwordErrors' => [],
            'preferences' => ProfileService::getPreferences(Session::currentUser()['id']),
            'message' => $this->messageFromQuery(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->checkCsrf();

        $result = ProfileService::updateProfile(Session::currentUser()['id'], $_POST);
        if (!$result['ok']) {
            $this->renderProfile(
                ['nom' => (string) ($_POST['nom'] ?? ''), 'email' => (string) ($_POST['email'] ?? '')],
                $result['errors']
            );
            return;
        }

        if (!empty($result['email_change_pending'])) {
            Flight::redirect('/profile?email_en_attente=1');
            return;
        }

        Flight::redirect('/profile?modifie=1');
    }

    public function changePassword(): void
    {
        $this->checkCsrf();

        $result = ProfileService::changePassword(
            Session::currentUser()['id'],
            (string) ($_POST['ancien_mot_de_passe'] ?? ''),
            (string) ($_POST['mot_de_passe'] ?? ''),
            (string) ($_POST['confirmation'] ?? '')
        );
        if (!$result['ok']) {
            $this->renderProfile(null, [], $result['errors']);
            return;
        }

        Flight::redirect('/profile?mot_de_passe=modifie');
    }

    public function updatePreferences(): void
    {
        $this->checkCsrf();
        ProfileService::savePreferences(Session::currentUser()['id'], $_POST);
        Flight::redirect('/profile?preferences=1');
    }

    private function renderProfile(?array $old = null, array $profileErrors = [], array $passwordErrors = []): void
    {
        $profile = ProfileService::getProfile(Session::currentUser()['id']);
        if ($profile === null) {
            Flight::halt(404, 'Profil introuvable.');
            return;
        }

        PageRenderer::render('profile', [
            'title' => 'Mon profil',
            'profile' => array_merge($profile, $old ?? []),
            'profileErrors' => $profileErrors,
            'passwordErrors' => $passwordErrors,
            'preferences' => ProfileService::getPreferences(Session::currentUser()['id']),
            'message' => null,
        ]);
    }

    private function checkCsrf(): void
    {
        if (!Csrf::verifyCsrf()) {
            Flight::halt(403, 'Requete refusee : jeton CSRF invalide.');
        }
    }

    private function messageFromQuery(): ?string
    {
        if (isset($_GET['modifie'])) {
            return 'Votre profil a ete modifie.';
        }
        if (isset($_GET['email_en_attente'])) {
            return 'Nouvelle adresse enregistree : verifiez-la via le lien envoye.';
        }
        if (isset($_GET['verification'])) {
            return 'Lien de verification renvoye a votre adresse e-mail.';
        }
        if (isset($_GET['mot_de_passe'])) {
            return 'Votre mot de passe a ete modifie.';
        }
        if (isset($_GET['preferences'])) {
            return 'Vos preferences ont ete enregistrees.';
        }
        return null;
    }
}
