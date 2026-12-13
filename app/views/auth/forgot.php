<?php require __DIR__ . '/../header.php'; ?>
<h1>Mot de passe oublie</h1>

<?php if ($message !== null): ?>
    <p class="flash-success">✔ <?= $message ?></p>
<?php endif; ?>

<form method="post" action="/forgot-password" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
    </p>
    <p><button type="submit" class="btn">Envoyer le lien</button></p>
</form>

<p><a href="/login">Retour a la connexion</a></p>
<?php require __DIR__ . '/../footer.php'; ?>