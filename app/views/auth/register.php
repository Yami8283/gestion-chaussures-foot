<?php require __DIR__ . '/../header.php'; ?>
<h1>Inscription</h1>

<?php $values = $data ?? ['name' => '', 'email' => '']; ?>

<form method="post" action="/register" onsubmit="return disableButton(this)">
    <p>
        Nom :
        <input type="text" name="name" value="<?= htmlspecialchars($values['name']) ?>">
        <?php if (isset($errors['name'])): ?>
            <span style="color:red"><?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>">
        <?php if (isset($errors['email'])): ?>
            <span style="color:red"><?= $errors['email'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Mot de passe :
        <input type="password" name="password">
        <?php if (isset($errors['password'])): ?>
            <span style="color:red"><?= $errors['password'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Confirmer :
        <input type="password" name="password_confirm">
        <?php if (isset($errors['password_confirm'])): ?>
            <span style="color:red"><?= $errors['password_confirm'] ?></span>
        <?php endif; ?>
    </p>
    <p><button type="submit">S'inscrire</button></p>
</form>

<p><a href="/login">Deja un compte ? Se connecter</a></p>

<script>
function disableButton(form) {
    var btn = form.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Envoi...';
    }
    return true;
}
</script>

<?php require __DIR__ . '/../footer.php'; ?>