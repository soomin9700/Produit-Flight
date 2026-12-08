<?php

namespace app\controllers;

use app\models\Utilisateur;
use Flight;
use flight\Engine;

class ProfileController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function show(): void
    {
        $profile = $this->getProfile();
        $flash = $_SESSION['profile_flash'] ?? null;
        unset($_SESSION['profile_flash']);

        $this->renderProfile($profile, [], [], [], $flash);
    }

    public function update(): void
    {
        $request = $this->app->request();
        $userId = $this->getCurrentUserId();
        $profileModel = new Utilisateur(Flight::db());
        $values = [
            'nom' => trim((string) ($request->data['nom'] ?? '')),
            'email' => trim((string) ($request->data['email'] ?? '')),
        ];
        $errors = [];

        if ($values['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        } elseif ($profileModel->emailExistsForOtherUser($values['email'], $userId)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($errors !== []) {
            $this->renderProfile($this->getProfile(), $values, $errors, [], null);
            return;
        }

        $profileModel->updateProfile($userId, $values['nom'], $values['email']);
        $_SESSION['user']['nom'] = $values['nom'];
        $_SESSION['user']['email'] = $values['email'];
        $_SESSION['profile_flash'] = [
            'type' => 'success',
            'message' => 'Vos informations ont été mises à jour.',
        ];

        Flight::redirect('/profile');
    }

    public function changePassword(): void
    {
        $request = $this->app->request();
        $currentPassword = (string) ($request->data['current_password'] ?? '');
        $newPassword = (string) ($request->data['new_password'] ?? '');
        $confirmPassword = (string) ($request->data['confirm_password'] ?? '');
        $errors = [];

        if ($currentPassword === '') {
            $errors['current_password'] = 'Veuillez saisir votre mot de passe actuel.';
        }

        if (strlen($newPassword) < 8) {
            $errors['new_password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Les deux nouveaux mots de passe ne correspondent pas.';
        }

        $profileModel = new Utilisateur(Flight::db());

        if ($errors === [] && !$profileModel->changePassword(
            $this->getCurrentUserId(),
            $currentPassword,
            $newPassword
        )) {
            $errors['current_password'] = 'Le mot de passe actuel est incorrect.';
        }

        if ($errors !== []) {
            $this->renderProfile($this->getProfile(), [], [], $errors, null);
            return;
        }

        $_SESSION['profile_flash'] = [
            'type' => 'success',
            'message' => 'Votre mot de passe a été modifié.',
        ];

        Flight::redirect('/profile');
    }

    private function getCurrentUserId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    private function getProfile(): array
    {
        return (new Utilisateur(Flight::db()))->getProfile($this->getCurrentUserId());
    }

    private function renderProfile(
        array $profile,
        array $values,
        array $profileErrors,
        array $passwordErrors,
        ?array $flash
    ): void {
        $this->app->render('info.php', [
            'user' => $profile,
            'values' => $values,
            'profileErrors' => $profileErrors,
            'passwordErrors' => $passwordErrors,
            'flash' => $flash,
        ]);
    }
}
