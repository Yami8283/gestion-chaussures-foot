<?php

class EmailVerification
{
    public static function createForUser($userId)
    {
        $pdo = getDb();

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $stmt = $pdo->prepare('INSERT INTO email_verifications (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $tokenHash, $expiresAt]);

        return $token;
    }

    public static function findValidByToken($token)
    {
        $pdo = getDb();

        $stmt = $pdo->prepare('SELECT * FROM email_verifications WHERE used_at IS NULL AND expires_at > datetime(\'now\') ORDER BY id DESC');
        $stmt->execute();
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            if (password_verify($token, $row['token_hash'])) {
                return $row;
            }
        }

        return null;
    }

    public static function markUsed($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE email_verifications SET used_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$id]);
    }
}