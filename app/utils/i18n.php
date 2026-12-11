<?php

function app_language(): string
{
    static $language = null;
    if ($language !== null) {
        return $language;
    }

    $language = 'fr';
    if (session_status() === PHP_SESSION_ACTIVE) {
        $userId = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT);
        if ($userId !== false && $userId > 0) {
            $preferences = (new \app\models\UserPreference(\Flight::db()))->getForUser($userId);
            if (in_array($preferences['language'] ?? null, ['fr', 'en'], true)) {
                $language = $preferences['language'];
            }
        }
    }

    return $language;
}

function t(string $key, ?string $language = null): string
{
    $language = in_array($language, ['fr', 'en'], true) ? $language : app_language();
    static $catalogues = [];

    if (!isset($catalogues[$language])) {
        $catalogues[$language] = require __DIR__ . '/../lang/' . $language . '.php';
    }
    if (!isset($catalogues['fr'])) {
        $catalogues['fr'] = require __DIR__ . '/../lang/fr.php';
    }

    return $catalogues[$language][$key] ?? $catalogues['fr'][$key] ?? $key;
}
