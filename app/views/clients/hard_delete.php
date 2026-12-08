<?php require __DIR__ . '/../header.php'; ?>
<h1>Suppression definitive</h1>
<p>Attention : cette action est irreversible.</p>
<p>Confirmer la suppression definitive de <?= $customer['first_name'] . ' ' . $customer['last_name'] ?> ?</p>

<form method="post" action="/clients/<?= $customer['id'] ?>/hard-delete">
    <button type="submit">Oui, supprimer definitivement</button>
</form>

<p><a href="/clients/<?= $customer['id'] ?>">Annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>