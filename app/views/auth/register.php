<?php require __DIR__ . '/../header.php'; ?>
<h1>Inscription</h1>

<?php $values = $data ?? ['name' => '', 'email' => '']; ?>

<form method="post" action="/register" onsubmit="return disableButton(this)">
    <p>
        Nom :
        <input type="text" name="name" value="<?= htmlspecialchars($values['name']) ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>">
        <?php if (isset($errors['email'])): ?>
            <span class="error">✖ <?= $errors['email'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Mot de passe :
        <input type="password" name="password">
        <?php if (isset($errors['password'])): ?>
            <span class="error">✖ <?= $errors['password'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Confirmer :
        <input type="password" name="password_confirm">
        <?php if (isset($errors['password_confirm'])): ?>
            <span class="error">✖ <?= $errors['password_confirm'] ?></span>
        <?php endif; ?>
    </p>
    <p><button type="submit" class="btn">S'inscrire</button></p>
</form>

<p><a href="/login">Deja un compte ? Se connecter</a></p>

<?php require __DIR__ . '/../footer.php'; ?>