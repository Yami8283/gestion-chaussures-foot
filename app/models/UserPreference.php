<?php

class UserPreference
{
    public static function get($userId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM user_preferences WHERE user_id = ?');
        $stmt->execute([$userId]);
        $pref = $stmt->fetch();

        if (!$pref) {
            $stmt = $pdo->prepare('INSERT INTO user_preferences (user_id) VALUES (?)');
            $stmt->execute([$userId]);
            $stmt = $pdo->prepare('SELECT * FROM user_preferences WHERE user_id = ?');
            $stmt->execute([$userId]);
            $pref = $stmt->fetch();
        }

        return $pref;
    }

    public static function update($userId, $language, $notifications)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE user_preferences SET language = ?, notifications = ?, updated_at = datetime(\'now\') WHERE user_id = ?');
        $stmt->execute([$language, $notifications, $userId]);
    }
}