<?php

class PasswordResetController
{
    public function requestForm()
    {
        Flight::render('auth/forgot', ['message' => null, 'email' => '']);
    }

    public function request()
    {
        $email = trim($_POST['email'] ?? '');

        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $message = 'Si un compte existe avec cet email, un lien de reinitialisation a ete envoye.';

                if ($user) {
            $recent = PasswordReset::countRecentRequests($user['id']);

            if ($recent < 3) {
                $token = PasswordReset::createForUser($user['id']);
                $link = 'http://localhost:8000/reset-password/' . $token;

                $logLine = date('Y-m-d H:i:s') . ' | ' . $email . ' | ' . $link . PHP_EOL;
                file_put_contents(__DIR__ . '/../../data/mails.log', $logLine, FILE_APPEND);

                AuditLog::log('password_reset_requested', 'user', $user['id']);
            } else {
                AuditLog::log('password_reset_rate_limited', 'user', $user['id']);
            }
        }

        Flight::render('auth/forgot', ['message' => $message, 'email' => $email]);
    }

    public function resetForm($token)
    {
        $reset = PasswordReset::findValidByToken($token);

        if (!$reset) {
            Flight::render('auth/reset', ['token' => null, 'error' => 'Lien invalide ou expire.', 'errors' => []]);
            return;
        }

        Flight::render('auth/reset', ['token' => $token, 'error' => null, 'errors' => []]);
    }

    public function reset($token)
    {
        $reset = PasswordReset::findValidByToken($token);

        if (!$reset) {
            Flight::render('auth/reset', ['token' => null, 'error' => 'Lien invalide ou expire.', 'errors' => []]);
            return;
        }

        $errors = [];
        if (strlen($_POST['password']) < 6) {
            $errors['password'] = 'Le mot de passe doit faire au moins 6 caracteres.';
        }
        if ($_POST['password'] !== $_POST['password_confirm']) {
            $errors['password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if (count($errors) > 0) {
            Flight::render('auth/reset', ['token' => $token, 'error' => null, 'errors' => $errors]);
            return;
        }

        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $reset['user_id']]);

        PasswordReset::markUsed($reset['id']);
        AuditLog::log('password_reset_success', 'user', $reset['user_id']);

        setFlash('Mot de passe reinitialise. Vous pouvez vous connecter.');
        Flight::redirect('/login');
    }
}