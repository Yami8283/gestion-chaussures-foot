<?php require __DIR__ . '/../header.php'; ?>
<h1>Mon profil</h1>
    <p><a href="/profile/preferences" class="btn btn-secondary">Mes preferences</a></p>
<?php if ($success !== null): ?>
    <p style="color:green"><?= $success ?></p>
<?php endif; ?>

<h2>Informations</h2>

<form method="post" action="/profile/info" onsubmit="return disableButton(this)">
    <p>
        Nom :
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
        <?php if (isset($errors['name'])): ?>
            <span style="color:red">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($user['email']) ?>">
        <?php if (isset($errors['email'])): ?>
            <span style="color:red">✖ <?= $errors['email'] ?></span>
        <?php endif; ?>
    </p>
    <p>Role : <?= $user['role'] ?></p>
    <p><button type="submit">Enregistrer</button></p>
</form>

<h2>Changer le mot de passe</h2>

<form method="post" action="/profile/password" onsubmit="return disableButton(this)">
    <p>
        Mot de passe actuel :
        <input type="password" name="current_password">
        <?php if (isset($errors['current_password'])): ?>
            <span style="color:red">✖ <?= $errors['current_password'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Nouveau mot de passe :
        <input type="password" name="new_password">
        <?php if (isset($errors['new_password'])): ?>
            <span style="color:red">✖ <?= $errors['new_password'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Confirmer :
        <input type="password" name="new_password_confirm">
        <?php if (isset($errors['new_password_confirm'])): ?>
            <span style="color:red">✖ <?= $errors['new_password_confirm'] ?></span>
        <?php endif; ?>
    </p>
    <p><button type="submit">Changer</button></p>
</form>