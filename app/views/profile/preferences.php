<?php require __DIR__ . '/../header.php'; ?>
<h1>Mes preferences</h1>

<form method="post" action="/profile/preferences" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Langue :
        <select name="language">
            <option value="fr" <?= $prefs['language'] === 'fr' ? 'selected' : '' ?>>Francais</option>
            <option value="en" <?= $prefs['language'] === 'en' ? 'selected' : '' ?>>English</option>
        </select>
    </p>
    <p>
        <label>
            <input type="checkbox" name="notifications" value="1" <?= $prefs['notifications'] ? 'checked' : '' ?>>
            Recevoir les notifications
        </label>
    </p>
    <p><button type="submit" class="btn">Enregistrer</button></p>
</form>

<div class="actions" style="margin-top: 32px;">
    <a href="/profile" class="btn btn-secondary">Retour au profil</a>
</div>
<?php require __DIR__ . '/../footer.php'; ?>