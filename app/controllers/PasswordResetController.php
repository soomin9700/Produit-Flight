<?php

namespace app\controllers;

use Flight;
use flight\Engine;
use PDO;

class PasswordResetController
{
    private const TOKEN_TTL_MINUTES = 30;
    private const MAX_REQUESTS_PER_HOUR = 5;

    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['password_reset_csrf'])) {
            $_SESSION['password_reset_csrf'] = bin2hex(random_bytes(32));
        }
    }

    private function validCsrf(): bool
    {
        $this->startSession();
        $submitted = $this->app->request()->data['csrf'] ?? '';
        return is_string($submitted)
            && hash_equals($_SESSION['password_reset_csrf'], $submitted);
    }

    public function requestForm(): void
    {
        $this->startSession();
        $this->app->render('Auth/password-reset-request', [
            'title' => 'Mot de passe oublié',
            'csrf' => $_SESSION['password_reset_csrf'],
        ]);
    }

    public function requestReset(): void
    {
        if (!$this->validCsrf()) {
            Flight::halt(400, 'Formulaire expiré. Veuillez recommencer.');
            return;
        }

        $email = strtolower(trim((string) ($this->app->request()->data['email'] ?? '')));
        $db = Flight::db();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ipHash = hash('sha256', $ip);
        $emailHash = hash('sha256', $email);

        $db->exec("DELETE FROM password_reset_attempts WHERE created_at < datetime('now', '-1 day')");
        $db->exec("DELETE FROM password_reset_tokens
            WHERE (used_at IS NOT NULL OR expires_at <= datetime('now'))
              AND created_at < datetime('now', '-1 day')");

        $rate = $db->prepare("SELECT COUNT(*) FROM password_reset_attempts
            WHERE created_at >= datetime('now', '-1 hour')
              AND (ip_hash = :ip OR email_hash = :email)");
        $rate->execute(['ip' => $ipHash, 'email' => $emailHash]);
        $limited = (int) $rate->fetchColumn() >= self::MAX_REQUESTS_PER_HOUR;

        if (!$limited) {
            $attempt = $db->prepare('INSERT INTO password_reset_attempts (ip_hash, email_hash) VALUES (:ip, :email)');
            $attempt->execute(['ip' => $ipHash, 'email' => $emailHash]);

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $find = $db->prepare('SELECT id FROM Utilisateur WHERE lower(email) = :email LIMIT 1');
                $find->execute(['email' => $email]);
                $userId = $find->fetchColumn();

                if ($userId !== false) {
                    $db->prepare('DELETE FROM password_reset_tokens WHERE user_id = :id AND used_at IS NULL')
                        ->execute(['id' => $userId]);
                    $rawToken = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
                    $tokenHash = hash('sha256', $rawToken);
                    $insert = $db->prepare("INSERT INTO password_reset_tokens (user_id, token_hash, expires_at)
                        VALUES (:user, :hash, datetime('now', '+" . self::TOKEN_TTL_MINUTES . " minutes'))");
                    $insert->execute(['user' => $userId, 'hash' => $tokenHash]);

                    // Envoi simulé : fichier privé, hors du répertoire public.
                    $logDirectory = __DIR__ . '/../log';
                    if (!is_dir($logDirectory)) {
                        mkdir($logDirectory, 0700, true);
                    }
                    $link = '/reinitialiser-mot-de-passe?token=' . rawurlencode($rawToken);
                    file_put_contents(
                        $logDirectory . '/password-reset.log',
                        date('c') . ' email=' . $email . ' lien=' . $link . PHP_EOL,
                        FILE_APPEND | LOCK_EX
                    );
                    @chmod($logDirectory . '/password-reset.log', 0600);
                }
            }
        }

        $this->app->render('Auth/password-reset-request', [
            'title' => 'Mot de passe oublié',
            'csrf' => $_SESSION['password_reset_csrf'],
            'message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation va être envoyé.',
        ]);
    }

    public function resetForm(): void
    {
        $this->startSession();
        $token = (string) ($this->app->request()->query['token'] ?? '');
        $valid = $this->findUsableToken($token) !== false;
        $this->app->render('Auth/password-reset-form', [
            'title' => 'Nouveau mot de passe',
            'csrf' => $_SESSION['password_reset_csrf'],
            'token' => $token,
            'valid' => $valid,
        ]);
    }

    private function findUsableToken(string $token)
    {
        if (!preg_match('/^[A-Za-z0-9_-]{43}$/', $token)) {
            return false;
        }
        $stmt = Flight::db()->prepare("SELECT id, user_id FROM password_reset_tokens
            WHERE token_hash = :hash AND used_at IS NULL AND expires_at > datetime('now') LIMIT 1");
        $stmt->execute(['hash' => hash('sha256', $token)]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function resetPassword(): void
    {
        if (!$this->validCsrf()) {
            Flight::halt(400, 'Formulaire expiré. Veuillez recommencer.');
            return;
        }

        $data = $this->app->request()->data;
        $token = (string) ($data['token'] ?? '');
        $password = (string) ($data['password'] ?? '');
        $confirmation = (string) ($data['password_confirmation'] ?? '');

        if (strlen($password) < 8 || $password !== $confirmation) {
            $this->app->render('Auth/password-reset-form', [
                'title' => 'Nouveau mot de passe',
                'csrf' => $_SESSION['password_reset_csrf'],
                'token' => $token,
                'valid' => $this->findUsableToken($token) !== false,
                'error' => 'Saisissez deux fois le même mot de passe (8 caractères minimum).',
            ]);
            return;
        }

        $db = Flight::db();
        $db->beginTransaction();
        try {
            $tokenRow = $this->findUsableToken($token);
            if ($tokenRow === false) {
                $db->rollBack();
                $this->app->render('Auth/password-reset-form', [
                    'title' => 'Nouveau mot de passe',
                    'csrf' => $_SESSION['password_reset_csrf'],
                    'token' => '',
                    'valid' => false,
                    'error' => 'Ce lien est invalide, expiré ou déjà utilisé.',
                ]);
                return;
            }

            $consume = $db->prepare("UPDATE password_reset_tokens SET used_at = datetime('now')
                WHERE id = :id AND used_at IS NULL AND expires_at > datetime('now')");
            $consume->execute(['id' => $tokenRow['id']]);
            if ($consume->rowCount() !== 1) {
                $db->rollBack();
                Flight::redirect('/login');
                return;
            }
            $update = $db->prepare('UPDATE Utilisateur SET motDePasse = :password WHERE id = :id');
            $update->execute([
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'id' => $tokenRow['user_id'],
            ]);
            $db->commit();
        } catch (\Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }

        $this->app->render('Auth/password-reset-form', [
            'title' => 'Nouveau mot de passe',
            'csrf' => $_SESSION['password_reset_csrf'],
            'token' => '',
            'valid' => false,
            'message' => 'Votre mot de passe a été modifié. Vous pouvez vous connecter.',
        ]);
    }
}
