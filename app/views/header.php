<?php startSession(); $u = currentUser(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Chaussures Foot</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav>
    <?php if ($u): ?>
        <a href="/">Clients</a>
        <a href="/dashboard">Tableau de bord</a>
        <a href="/profile">Profil</a>
        <a href="/products">Produits</a>
        <a href="/orders">Commandes</a>
        <?php if ($u['role'] === 'administrateur'): ?>
            <a href="/admin/journal">Journal</a>
            <?php endif; ?>
            <?php if ($u['role'] === 'administrateur'): ?>
    <a href="/admin/trash">Corbeille</a>
<?php endif; ?>
            <?php if ($u && $u['email_verified_at'] === null): ?>
    <p class="error">✖ Votre adresse email n'est pas verifiee. <a href="/resend-verification">Renvoyer le lien</a></p>
<?php endif; ?>
        <span class="nav-right">
            <?= $u['name'] ?> (<?= $u['role'] ?>) — <a href="/logout">Deconnexion</a>
        </span>
    <?php else: ?>
        <a href="/login">Connexion</a>
        <a href="/register">Inscription</a>
    <?php endif; ?>
</nav>
<main>
<?php $flash = getFlash(); ?>
<?php if ($flash !== null): ?>
    <p class="flash-success">✔ <?= $flash ?></p>
<?php endif; ?>