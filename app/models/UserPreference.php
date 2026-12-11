<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class UserPreference extends BaseModel
{
    protected $table = 'UserPreference';
    protected $pk = 'idUtilisateur';

    public function getForUser(int $userId): array
    {
        if ($userId <= 0) {
            throw new InvalidArgumentException('A valid user ID is required.');
        }

        $stmt = $this->db->prepare(
            'SELECT idUtilisateur, language, notifications_enabled
             FROM UserPreference
             WHERE idUtilisateur = ?'
        );
        $stmt->execute([$userId]);
        $preferences = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($preferences !== false) {
            return $preferences;
        }

        $insert = $this->db->prepare(
            'INSERT OR IGNORE INTO UserPreference (idUtilisateur) VALUES (?)'
        );
        $insert->execute([$userId]);
        $stmt->execute([$userId]);
        $preferences = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($preferences === false) {
            throw new \RuntimeException('Unable to load user preferences.');
        }

        return $preferences;
    }

    public function saveForUser(int $userId, string $language, bool $notificationsEnabled): void
    {
        if ($userId <= 0 || !in_array($language, ['fr', 'en'], true)) {
            throw new InvalidArgumentException('Invalid user preferences.');
        }

        $stmt = $this->db->prepare(
            'INSERT INTO UserPreference (idUtilisateur, language, notifications_enabled)
             VALUES (:userId, :language, :notificationsEnabled)
             ON CONFLICT(idUtilisateur) DO UPDATE SET
                language = excluded.language,
                notifications_enabled = excluded.notifications_enabled,
                updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            'userId' => $userId,
            'language' => $language,
            'notificationsEnabled' => $notificationsEnabled ? 1 : 0,
        ]);
    }
}
