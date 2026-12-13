<?php require __DIR__ . '/../header.php'; ?>
<h1>Connexion</h1>

<?php if ($error !== null): ?>
    <p class="error">✖ <?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/login" class="auth-form" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
    </p>

    <!-- <div> au lieu de <p> : une <div> dans un <p> est du HTML invalide -->
    <div>
        Mot de passe :
        <div class="password-wrapper">
            <input type="password" name="password" id="password-field">
            <!-- data-target = id du champ que ce bouton contrôle (lu par le footer) -->
            <button type="button" class="toggle-password" data-target="password-field">
                <!-- Œil ouvert : visible seulement quand le mot de passe est AFFICHÉ -->
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <!-- Œil barré : visible seulement quand le mot de passe est CACHÉ -->
                <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
            </button>
        </div>
    </div>

    <p><button type="submit" class="btn">Se connecter</button></p>
</form>

<div class="login-links">
    <a href="/forgot-password">Mot de passe oublie ?</a>
    <span class="separator">•</span>
    <a href="/resend-verification">Renvoyer le lien</a>
    <span class="separator">•</span>
    <a href="/register">Creer un compte</a>
</div>

<!-- Pas de <script> ici : la logique de l'œil est dans footer.php -->

<?php require __DIR__ . '/../footer.php'; ?>