<?php

class ProfileController
{
    public function show()
    {
        $user = currentUser();
        Flight::render('profile/show', ['user' => $user, 'errors' => [], 'success' => null]);
    }

        public function updatePassword()
    {
        $user = currentUser();
        $errors = [];

        if (!password_verify($_POST['current_password'], $user['password_hash'])) {
            $errors['current_password'] = 'Mot de passe actuel incorrect.';
        }
        if (strlen($_POST['new_password']) < 6) {
            $errors['new_password'] = 'Le nouveau mot de passe doit faire au moins 6 caracteres.';
        }
        if ($_POST['new_password'] !== $_POST['new_password_confirm']) {
            $errors['new_password_confirm'] = 'Les deux nouveaux mots de passe ne correspondent pas.';
        }

        if (count($errors) > 0) {
            Flight::render('profile/show', ['user' => $user, 'errors' => $errors, 'success' => null]);
            return;
        }

        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), $user['id']]);

        setFlash('Mot de passe modifie.');
        Flight::redirect('/profile');
    }

        public function updateInfo()
    {
        $user = currentUser();
        $errors = [];

        if (trim($_POST['name']) === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        }
        if (trim($_POST['email']) === '' || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide.';
        }

        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$_POST['email'], $user['id']]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Cet email est deja utilise.';
        }

        if (count($errors) > 0) {
            Flight::render('profile/show', ['user' => $user, 'errors' => $errors, 'success' => null]);
            return;
        }

        $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
        $stmt->execute([$_POST['name'], $_POST['email'], $user['id']]);

        setFlash('Profil mis a jour.');
        Flight::redirect('/profile');
    }
}