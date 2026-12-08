<?php require __DIR__ . '/../header.php'; ?>
<p><a href="/">Clients</a> &gt; <?= $customer['first_name'] . ' ' . $customer['last_name'] ?></p>
<h1>Fiche client</h1>
<p><strong>ID :</strong> <?= $customer['id'] ?></p>
<p><strong>Nom :</strong> <?= $customer['first_name'] . ' ' . $customer['last_name'] ?></p>
<p><strong>Email :</strong> <?= $customer['email'] ?></p>
<p><strong>Telephone :</strong> <?= $customer['phone'] ?></p>
<p><strong>Adresse :</strong> <?= $customer['address'] ?></p>
<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/clients/<?= $customer['id'] ?>/edit">Modifier</a></p>
    <p><a href="/clients/<?= $customer['id'] ?>/delete">Supprimer</a></p>
<?php endif; ?>
<?php if ($u['role'] === 'administrateur'): ?>
    <p><a href="/clients/<?= $customer['id'] ?>/hard-delete">Suppression definitive</a></p>
<?php endif; ?>
<p><a href="/">Retour a la liste</a></p>
<?php require __DIR__ . '/../footer.php'; ?>