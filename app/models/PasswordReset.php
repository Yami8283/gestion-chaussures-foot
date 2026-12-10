<?php

class PasswordReset
{
    public static function createForUser($userId)
    {
        $pdo = getDb();

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $tokenHash, $expiresAt]);

        return $token;
    }

    public static function findValidByToken($token)
    {
        $pdo = getDb();

        $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE used_at IS NULL AND expires_at > datetime(\'now\') ORDER BY id DESC');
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
        $stmt = $pdo->prepare('UPDATE password_resets SET used_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$id]);
    }

        public static function countRecentRequests($userId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM password_resets WHERE user_id = ? AND created_at > datetime(\'now\', \'-1 hour\')');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}