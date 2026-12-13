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
    <div class="nav-links">
        <?php if ($u): ?>
            <a href="/"><?= t('clients') ?></a>
            <a href="/dashboard"><?= t('dashboard') ?></a>
            <a href="/profile"><?= t('profile') ?></a>
            <a href="/products"><?= t('products') ?></a>
            <a href="/orders"><?= t('orders') ?></a>
            <?php if ($u['role'] === 'administrateur'): ?>
                <a href="/admin/journal">Journal</a>
                <a href="/admin/trash">Corbeille</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/login">Connexion</a>
            <a href="/register">Inscription</a>
        <?php endif; ?>
    </div>

    <?php if ($u): ?>
        <div class="nav-right">
            <span class="user-info"><?= $u['name'] ?> (<?= $u['role'] ?>)</span>
            <a href="/logout" class="logout-link"><?= t('logout') ?></a>
        </div>
    <?php endif; ?>
</nav>
<main>
<?php $flash = getFlash(); ?>
<?php if ($flash !== null): ?>
    <p class="flash-success">✔ <?= $flash ?></p>
<?php endif; ?>