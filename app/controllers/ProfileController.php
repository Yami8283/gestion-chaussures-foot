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
            $errors[] = 'Mot de passe actuel incorrect.';
        }
        if (strlen($_POST['new_password']) < 6) {
            $errors[] = 'Le nouveau mot de passe doit faire au moins 6 caracteres.';
        }
        if ($_POST['new_password'] !== $_POST['new_password_confirm']) {
            $errors[] = 'Les deux nouveaux mots de passe ne correspondent pas.';
        }

        if (count($errors) > 0) {
            Flight::render('profile/show', ['user' => $user, 'errors' => $errors, 'success' => null]);
            return;
        }

        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), $user['id']]);

        Flight::render('profile/show', ['user' => $user, 'errors' => [], 'success' => 'Mot de passe modifie.']);
    }
}