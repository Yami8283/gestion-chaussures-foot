<h1>Inscription</h1>

<?php if (count($errors) > 0): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php $values = $data ?? ['name' => '', 'email' => '']; ?>

<form method="post" action="/register">
    <p>Nom : <input type="text" name="name" value="<?= htmlspecialchars($values['name']) ?>"></p>
    <p>Email : <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>"></p>
    <p>Mot de passe : <input type="password" name="password"></p>
    <p>Confirmer : <input type="password" name="password_confirm"></p>
    <p><button type="submit">S'inscrire</button></p>
</form>

<p><a href="/login">Deja un compte ? Se connecter</a></p>