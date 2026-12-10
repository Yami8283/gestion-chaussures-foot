<?php require __DIR__ . '/../header.php'; ?>
<h1>Connexion</h1>

<?php if ($error !== null): ?>
    <p style="color:red">✖ <?= $error ?></p>
<?php endif; ?>

<form method="post" action="/login">
    <p>Email : <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"></p>
    <p>Mot de passe : <input type="password" name="password"></p>
   <button type="submit" class="btn">Se connecter</button>
</form>

<p><a href="/register">Creer un compte</a></p>
<p><a href="/forgot-password">Mot de passe oublie ?</a></p>
<p><a href="/resend-verification">Renvoyer le lien de verification</a></p>