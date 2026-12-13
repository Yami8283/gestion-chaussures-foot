<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/">Clients</a> &gt; <a href="/clients/<?= $customer['id'] ?>"><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></a> &gt; Supprimer</p>
<h1>Supprimer le client</h1>
<p>Confirmer la suppression de <?= $customer['first_name'] . ' ' . $customer['last_name'] ?> ?

<form method="post" action="/clients/<?= $customer['id'] ?>/delete">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <button type="submit" class="btn">Supprimer</button>


<a href="/clients/1" class="btn btn-danger">annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>