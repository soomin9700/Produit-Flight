<?php

namespace app\controllers;

use app\models\Utilisateur;
use app\models\HistoriqueEmail;
use app\models\UserPreference;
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
            $errors['nom'] = t('profile.error_name');
        }

        $currentProfile = $this->getProfile();
        $emailChanged = strcasecmp($values['email'], (string) ($currentProfile['email'] ?? '')) !== 0;

        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = t('profile.error_email');
        } elseif ($emailChanged && $profileModel->emailExistsForOtherUser($values['email'], $userId)) {
            $errors['email'] = t('profile.error_email_taken');
        }

        if ($errors !== []) {
            $this->renderProfile($this->getProfile(), $values, $errors, [], null);
            return;
        }

        $emailHistory = new HistoriqueEmail(Flight::db());
        if ($emailChanged && !$emailHistory->requestChange($userId, $values['email'])) {
            $errors['email'] = t('profile.error_email_pending');
            $this->renderProfile($currentProfile, $values, $errors, [], null);
            return;
        }

        // L’adresse active reste inchangée jusqu’à l’approbation admin et la confirmation.
        $profileModel->updateProfile($userId, $values['nom'], (string) $currentProfile['email']);
        $_SESSION['user']['nom'] = $values['nom'];
        $_SESSION['profile_flash'] = [
            'type' => 'success',
            'message' => $emailChanged
                ? t('profile.profile_updated_email_pending')
                : t('profile.profile_updated'),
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
            $errors['current_password'] = t('profile.error_current_password_required');
        }

        if (strlen($newPassword) < 8) {
            $errors['new_password'] = t('profile.error_password_length');
        }

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = t('profile.error_password_mismatch');
        }

        $profileModel = new Utilisateur(Flight::db());

        if ($errors === [] && !$profileModel->changePassword(
            $this->getCurrentUserId(),
            $currentPassword,
            $newPassword
        )) {
            $errors['current_password'] = t('profile.error_current_password');
        }

        if ($errors !== []) {
            $this->renderProfile($this->getProfile(), [], [], $errors, null);
            return;
        }

        $_SESSION['profile_flash'] = [
            'type' => 'success',
            'message' => t('profile.password_changed'),
        ];

        Flight::redirect('/profile');
    }

    public function resendEmailVerification(): void
    {
        $sent = (new HistoriqueEmail(Flight::db()))->resend($this->getCurrentUserId());
        $_SESSION['profile_flash'] = [
            'type' => $sent ? 'success' : 'error',
            'message' => $sent
                ? t('profile.verification_resent')
                : t('profile.no_verification_pending'),
        ];
        Flight::redirect('/profile');
    }

    public function updatePreferences(): void
    {
        $request = $this->app->request();
        $languageValue = $request->data['language'] ?? null;
        $notificationValue = $request->data['notifications_enabled'] ?? null;
        $language = is_string($languageValue) ? $languageValue : '';
        $notificationString = is_scalar($notificationValue) ? (string) $notificationValue : '';
        $notificationsEnabled = filter_var($notificationString, FILTER_VALIDATE_INT);

        if (
            !in_array($language, ['fr', 'en'], true) ||
            $notificationsEnabled === false ||
            !in_array($notificationsEnabled, [0, 1], true)
        ) {
            $_SESSION['profile_flash'] = [
                'type' => 'error',
                'message' => t('profile.preferences_invalid'),
            ];
            Flight::redirect('/profile');
            return;
        }

        (new UserPreference(Flight::db()))->saveForUser(
            $this->getCurrentUserId(),
            $language,
            $notificationsEnabled === 1
        );
        $_SESSION['profile_flash'] = [
            'type' => 'success',
            'message' => t('profile.preferences_saved', $language),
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
            'pendingEmail' => (new HistoriqueEmail(Flight::db()))->pendingForUser($this->getCurrentUserId()),
            'preferences' => (new UserPreference(Flight::db()))->getForUser($this->getCurrentUserId()),
        ]);
    }
}
