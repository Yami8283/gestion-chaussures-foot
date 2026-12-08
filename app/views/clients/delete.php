<?php require __DIR__ . '/../header.php'; ?>
<p><a href="/">Clients</a> &gt; <a href="/clients/<?= $customer['id'] ?>"><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></a> &gt; Supprimer</p>
<h1>Supprimer le client</h1>
<p>Confirmer la suppression de <?= $customer['first_name'] . ' ' . $customer['last_name'] ?> ?</p>

<form method="post" action="/clients/<?= $customer['id'] ?>/delete">
    <button type="submit">Oui, supprimer</button>
</form>

<p><a href="/clients/<?= $customer['id'] ?>">Annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>