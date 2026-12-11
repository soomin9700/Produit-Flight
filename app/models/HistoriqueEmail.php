<?php

namespace app\models;

use PDO;

class HistoriqueEmail
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    private function stateId(string $code): int
    {
        $stmt = $this->db->prepare('SELECT id FROM EtatEmail WHERE code = :code');
        $stmt->execute(['code' => $code]);
        return (int) $stmt->fetchColumn();
    }

    public function requestChange(int $userId, string $email): bool
    {
        $check = $this->db->prepare('SELECT id FROM Utilisateur WHERE lower(email) = lower(:email) AND id <> :id LIMIT 1');
        $check->execute(['email' => $email, 'id' => $userId]);
        if ($check->fetchColumn() !== false) {
            return false;
        }

        $active = $this->db->prepare('SELECT email FROM Utilisateur WHERE id = :id');
        $active->execute(['id' => $userId]);
        if (strcasecmp((string) $active->fetchColumn(), $email) === 0) {
            return true;
        }

        $otherPending = $this->db->prepare("SELECT 1 FROM HistoriqueEmail h
            JOIN EtatEmail e ON e.id = h.idEtat
            WHERE lower(h.email) = lower(:email) AND h.idUtilisateur <> :id
              AND e.code IN ('attente_admin', 'attente_confirmation') LIMIT 1");
        $otherPending->execute(['email' => $email, 'id' => $userId]);
        if ($otherPending->fetchColumn() !== false) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $supersede = $this->db->prepare("UPDATE HistoriqueEmail SET idEtat = :refuse,
                empreinteJeton = NULL, expirationJeton = NULL
                WHERE idUtilisateur = :id AND idEtat IN (:admin, :verify)");
            $supersede->execute([
                'refuse' => $this->stateId('refuse'),
                'id' => $userId,
                'admin' => $this->stateId('attente_admin'),
                'verify' => $this->stateId('attente_confirmation'),
            ]);
            $insert = $this->db->prepare('INSERT INTO HistoriqueEmail (idUtilisateur, email, idEtat)
                VALUES (:user, :email, :state)');
            $insert->execute([
                'user' => $userId,
                'email' => $email,
                'state' => $this->stateId('attente_admin'),
            ]);
            $this->db->commit();
            return true;
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function pendingForUser(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT h.id, h.email, h.dateCreation, e.code AS etat, e.libelle AS etatLibelle
            FROM HistoriqueEmail h JOIN EtatEmail e ON e.id = h.idEtat
            WHERE h.idUtilisateur = :id AND e.code IN ('attente_admin', 'attente_confirmation')
            ORDER BY h.id DESC LIMIT 1");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function adminQueue(): array
    {
        $stmt = $this->db->prepare("SELECT h.id, h.email, h.dateCreation, u.nom, u.email AS emailActuel,
                e.libelle AS etatLibelle
            FROM HistoriqueEmail h JOIN Utilisateur u ON u.id = h.idUtilisateur
            JOIN EtatEmail e ON e.id = h.idEtat
            WHERE e.code = 'attente_admin' ORDER BY h.dateCreation ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function approve(int $historyId, int $adminId): ?string
    {
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $stmt = $this->db->prepare("UPDATE HistoriqueEmail
            SET idEtat = :verify, empreinteJeton = :hash,
                expirationJeton = datetime('now', '+24 hours'), validePar = :admin,
                dateValidation = datetime('now')
            WHERE id = :id AND idEtat = :pending");
        $stmt->execute([
            'verify' => $this->stateId('attente_confirmation'),
            'hash' => hash('sha256', $token),
            'admin' => $adminId,
            'id' => $historyId,
            'pending' => $this->stateId('attente_admin'),
        ]);
        if ($stmt->rowCount() !== 1) {
            return null;
        }

        $query = $this->db->prepare('SELECT email FROM HistoriqueEmail WHERE id = :id');
        $query->execute(['id' => $historyId]);
        $email = (string) $query->fetchColumn();
        $this->writeVerificationLink($email, $token);
        return $email;
    }

    public function reject(int $historyId, int $adminId): bool
    {
        $stmt = $this->db->prepare("UPDATE HistoriqueEmail SET idEtat = :rejected, validePar = :admin,
                dateValidation = datetime('now')
            WHERE id = :id AND idEtat = :pending");
        $stmt->execute([
            'rejected' => $this->stateId('refuse'),
            'admin' => $adminId,
            'id' => $historyId,
            'pending' => $this->stateId('attente_admin'),
        ]);
        return $stmt->rowCount() === 1;
    }

    public function resend(int $userId): bool
    {
        $pending = $this->db->prepare("SELECT id, email FROM HistoriqueEmail
            WHERE idUtilisateur = :id AND idEtat = :state ORDER BY id DESC LIMIT 1");
        $pending->execute(['id' => $userId, 'state' => $this->stateId('attente_confirmation')]);
        $row = $pending->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;
        }
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $update = $this->db->prepare("UPDATE HistoriqueEmail SET empreinteJeton = :hash,
            expirationJeton = datetime('now', '+24 hours') WHERE id = :id");
        $update->execute(['hash' => hash('sha256', $token), 'id' => $row['id']]);
        $this->writeVerificationLink((string) $row['email'], $token);
        return true;
    }

    public function verify(string $token): bool
    {
        if (!preg_match('/^[A-Za-z0-9_-]{43}$/', $token)) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare("SELECT h.id, h.idUtilisateur, h.email FROM HistoriqueEmail h
                WHERE h.empreinteJeton = :hash AND h.idEtat = :state
                  AND h.expirationJeton > datetime('now') LIMIT 1");
            $query->execute([
                'hash' => hash('sha256', $token),
                'state' => $this->stateId('attente_confirmation'),
            ]);
            $row = $query->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $this->db->rollBack();
                return false;
            }
            $collision = $this->db->prepare('SELECT 1 FROM Utilisateur WHERE lower(email) = lower(:email) AND id <> :id LIMIT 1');
            $collision->execute(['email' => $row['email'], 'id' => $row['idUtilisateur']]);
            if ($collision->fetchColumn() !== false) {
                $this->db->rollBack();
                return false;
            }

            $this->db->prepare("UPDATE HistoriqueEmail SET idEtat = :replaced
                WHERE idUtilisateur = :user AND idEtat = :active")
                ->execute([
                    'replaced' => $this->stateId('remplace'),
                    'user' => $row['idUtilisateur'],
                    'active' => $this->stateId('actif'),
                ]);
            $this->db->prepare("UPDATE HistoriqueEmail SET idEtat = :active, dateVerification = datetime('now'),
                empreinteJeton = NULL, expirationJeton = NULL WHERE id = :id")
                ->execute(['active' => $this->stateId('actif'), 'id' => $row['id']]);
            $this->db->prepare("UPDATE Utilisateur SET email = :email, email_verified_at = datetime('now') WHERE id = :id")
                ->execute(['email' => $row['email'], 'id' => $row['idUtilisateur']]);
            $this->db->commit();
            return true;
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    private function writeVerificationLink(string $email, string $token): void
    {
        $directory = __DIR__ . '/../log';
        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }
        $line = date('c') . ' email=' . $email . ' lien=/verifier-email?token=' . rawurlencode($token) . PHP_EOL;
        file_put_contents($directory . '/email-verification.log', $line, FILE_APPEND | LOCK_EX);
        @chmod($directory . '/email-verification.log', 0600);
    }
}
