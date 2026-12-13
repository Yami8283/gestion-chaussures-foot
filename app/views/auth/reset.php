<?php require __DIR__ . '/../header.php'; ?>
<h1>Nouveau mot de passe</h1>

<?php if ($error !== null): ?>
    <p class="error">✖ <?= $error ?></p>
<?php endif; ?>

<?php if ($token !== null): ?>
    <form method="post" action="/reset-password/<?= $token ?>" onsubmit="return disableButton(this)">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <p>
            Nouveau mot de passe :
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
        <p><button type="submit" class="btn">Changer le mot de passe</button></p>
    </form>
<?php else: ?>
    <p><a href="/forgot-password">Faire une nouvelle demande</a></p>
<?php endif; ?>

<?php require __DIR__ . '/../footer.php'; ?>