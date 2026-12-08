<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/">Clients</a> &gt; Jean Rakoto</p>
<h1>Supprimer le client</h1>
<p>Confirmer la suppression de <?= $customer['first_name'] . ' ' . $customer['last_name'] ?> ?</p>

<form method="post" action="/clients/<?= $customer['id'] ?>/delete">
    <button type="submit" class="btn">Supprimer</button>
</form>

<a href="/clients/1/delete" class="btn btn-danger">annuler</a>
<?php require __DIR__ . '/../footer.php'; ?>