<?php require __DIR__ . '/../header.php'; ?>
<h1>Mon profil</h1>

<p><strong>Nom :</strong> <?= $user['name'] ?></p>
<p><strong>Email :</strong> <?= $user['email'] ?></p>
<p><strong>Role :</strong> <?= $user['role'] ?></p>

<h2>Changer le mot de passe</h2>

<?php if ($success !== null): ?>
    <p style="color:green"><?= $success ?></p>
<?php endif; ?>

<?php if (count($errors) > 0): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="/profile/password">
    <p>Mot de passe actuel : <input type="password" name="current_password"></p>
    <p>Nouveau mot de passe : <input type="password" name="new_password"></p>
    <p>Confirmer : <input type="password" name="new_password_confirm"></p>
    <p><button type="submit">Changer</button></p>
</form>
<?php require __DIR__ . '/../footer.php'; ?>