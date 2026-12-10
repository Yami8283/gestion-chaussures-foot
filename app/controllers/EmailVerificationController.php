<?php

class EmailVerificationController
{
    public function verify($token)
    {
        $verification = EmailVerification::findValidByToken($token);

        if (!$verification) {
            Flight::render('error', ['code' => 400, 'title' => 'Lien invalide', 'message' => 'Ce lien de verification est invalide ou expire.', 'backUrl' => '/login']);
            return;
        }

        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE users SET email_verified_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$verification['user_id']]);

        EmailVerification::markUsed($verification['id']);
        AuditLog::log('email_verified', 'user', $verification['user_id']);

        setFlash('Adresse email verifiee. Vous pouvez vous connecter.');
        Flight::redirect('/login');
    }

    public function resendForm()
    {
        Flight::render('auth/resend_verification', ['message' => null, 'email' => '']);
    }

    public function resend()
    {
        $email = trim($_POST['email'] ?? '');

        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND email_verified_at IS NULL');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $message = 'Si un compte non verifie existe avec cet email, un nouveau lien a ete envoye.';

        if ($user) {
            $token = EmailVerification::createForUser($user['id']);
            $link = 'http://localhost:8000/verify-email/' . $token;

            $logLine = date('Y-m-d H:i:s') . ' | ' . $email . ' | RENVOI VERIFICATION : ' . $link . PHP_EOL;
            file_put_contents(__DIR__ . '/../../data/mails.log', $logLine, FILE_APPEND);

            AuditLog::log('email_verification_resent', 'user', $user['id']);
        }

        Flight::render('auth/resend_verification', ['message' => $message, 'email' => $email]);
    }
}