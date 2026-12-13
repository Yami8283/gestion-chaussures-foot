<?php require __DIR__ . '/../header.php'; ?>
<h1>Suppression definitive</h1>
<p class="breadcrumb"><a href="/">Clients</a> &gt; <a href="/clients/<?= $customer['id'] ?>"><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></a> &gt; Suppression definitive</p>

<form method="post" action="/clients/<?= $customer['id'] ?>/hard-delete">
   <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
   <p>Attention : cette action est irreversible.</p>
   <button type="submit" class="btn">Oui supprimer definitivement</button>

<a href="/clients/<?= $customer['id'] ?>" class ="btn btn-danger">Annuler</a></form>
<?php require __DIR__ . '/../footer.php'; ?>