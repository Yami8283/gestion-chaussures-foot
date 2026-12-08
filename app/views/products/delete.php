<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/">Clients</a> &gt; Jean Rakoto</p>
<h1>Supprimer le produit</h1>
<p>Confirmer la suppression de <?= $product['name'] ?> ?</p>

<form method="post" action="/products/<?= $product['id'] ?>/delete">
    <button type="submit">Oui, supprimer</button>
</form>

<p><a href="/products/<?= $product['id'] ?>">Annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>