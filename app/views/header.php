<?php startSession(); $u = currentUser(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Chaussures Foot</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { background: #222; padding: 10px; margin-bottom: 20px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 8px; }
    </style>
</head>
<body>
    <?php $flash = getFlash(); ?>
<?php if ($flash !== null): ?>
    <p style="color:green; font-weight:bold;">✔ <?= $flash ?></p>
<?php endif; ?>
<nav>
    <?php if ($u): ?>
        <a href="/">Clients</a>
        <a href="/dashboard">Tableau de bord</a>
        <a href="/profile">Profil</a>
        <a href="/products">Produits</a>
        <a href="/orders">Commandes</a>
        <span style="color:#aaa; float:right;">
            <?= $u['name'] ?> (<?= $u['role'] ?>) — <a href="/logout">Deconnexion</a>
        </span>
    <?php else: ?>
        <a href="/login">Connexion</a>
        <a href="/register">Inscription</a>
    <?php endif; ?>
</nav>