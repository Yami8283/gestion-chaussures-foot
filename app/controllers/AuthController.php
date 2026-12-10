<?php

class AuthController
{
    public function loginForm()
    {
        Flight::render('auth/login', ['error' => null, 'email' => '']);
    }

    public function login()
    {
        startSession();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            AuditLog::log('login_failed', 'user', null, 'Email tente : ' . $email);
            Flight::render('auth/login', ['error' => 'Identifiants incorrects.', 'email' => $email]);
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        AuditLog::log('login_success', 'user', $user['id']);
                setFlash('Connexion reussie.');
                
        Flight::redirect('/');
    }

    public function logout()
    {
        startSession();
        session_destroy();
        Flight::redirect('/login');
    }

    public function registerForm()
    {
        Flight::render('auth/register', ['errors' => [], 'data' => null]);
    }

    public function register()
    {
        $errors = $this->validateRegister($_POST);

        if (count($errors) > 0) {
            Flight::render('auth/register', ['errors' => $errors, 'data' => $_POST]);
            return;
        }

                $pdo = getDb();
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            'utilisateur'
        ]);

        $userId = $pdo->lastInsertId();

        $token = EmailVerification::createForUser($userId);
        $link = 'http://localhost:8000/verify-email/' . $token;

        $logLine = date('Y-m-d H:i:s') . ' | ' . $_POST['email'] . ' | VERIFICATION : ' . $link . PHP_EOL;
        file_put_contents(__DIR__ . '/../../data/mails.log', $logLine, FILE_APPEND);

        setFlash('Compte cree. Un lien de verification a ete envoye.');
        Flight::redirect('/login');
    }

        private function validateRegister($data)
{
    $errors = [];

    if (trim($data['name']) === '') {
        $errors['name'] = 'Le nom est obligatoire.';
    }
    if (trim($data['email']) === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'L\'email n\'est pas valide.';
    }
    if (strlen($data['password']) < 6) {
        $errors['password'] = 'Le mot de passe doit faire au moins 6 caracteres.';
    }
    if ($data['password'] !== $data['password_confirm']) {
        $errors['password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
    }

    return $errors;
}
}