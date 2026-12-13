<?php require __DIR__ . '/../header.php'; ?>
<h1>Mon profil</h1>
<div class="actions" style="margin-bottom: 32px;">
    <a href="/profile/preferences" class="btn btn-secondary">Mes preferences</a>
</div>

<?php if ($success !== null): ?>
    <!-- htmlspecialchars : on n'affiche jamais un texte brut dans la page -->
    <p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<h2>Informations</h2>

<form method="post" action="/profile/info" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Nom :
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error">✖ <?= htmlspecialchars($errors['name']) ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <!-- type="email" : le navigateur vérifie déjà le format -->
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">
        <?php if (isset($errors['email'])): ?>
            <span class="error">✖ <?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>
    </p>
    <p>Role : <?= htmlspecialchars($user['role']) ?></p>
    <p><button type="submit" class="btn">Enregistrer</button></p>
</form>

<h2>Changer le mot de passe</h2>

<form method="post" action="/profile/password" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>Mot de passe actuel :</p>
    <div class="password-wrapper">
        <input type="password" name="current_password" id="current-password-field">
        <!-- data-target = id du champ contrôlé (le footer s'occupe du reste) -->
        <button type="button" class="toggle-password" data-target="current-password-field">
            <!-- Œil ouvert : visible quand le mot de passe est AFFICHÉ -->
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <!-- Œil barré : visible quand le mot de passe est CACHÉ -->
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
        </button>
    </div>
    <?php if (isset($errors['current_password'])): ?>
        <span class="error">✖ <?= htmlspecialchars($errors['current_password']) ?></span>
    <?php endif; ?>

    <p style="margin-top: 24px;">Nouveau mot de passe :</p>
    <div class="password-wrapper">
        <input type="password" name="new_password" id="new-password-field">
        <button type="button" class="toggle-password" data-target="new-password-field">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
        </button>
    </div>
    <?php if (isset($errors['new_password'])): ?>
        <span class="error">✖ <?= htmlspecialchars($errors['new_password']) ?></span>
    <?php endif; ?>

    <p style="margin-top: 24px;">Confirmer :</p>
    <div class="password-wrapper">
        <input type="password" name="new_password_confirm" id="new-password-confirm-field">
        <button type="button" class="toggle-password" data-target="new-password-confirm-field">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
        </button>
    </div>
    <?php if (isset($errors['new_password_confirm'])): ?>
        <span class="error">✖ <?= htmlspecialchars($errors['new_password_confirm']) ?></span>
    <?php endif; ?>

    <p style="margin-top: 24px;"><button type="submit" class="btn">Changer</button></p>
</form>

<!-- Pas de <script> ici : la logique de l'œil est dans footer.php -->

<?php require __DIR__ . '/../footer.php'; ?>