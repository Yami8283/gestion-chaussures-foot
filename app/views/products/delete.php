<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/products">Produits</a> &gt; <a href="/products/<?= $product['id'] ?>"><?= $product['name'] ?></a> &gt; Supprimer</p>
<h1>Supprimer le produit</h1>
<p>Confirmer la suppression de <?= $product['name'] ?> ?</p>

<form method="post" action="/products/<?= $product['id'] ?>/delete">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <button type="submit">Oui, supprimer</button>


<a href="/products/<?= $product['id'] ?>" class="btn btn-danger">Annuler</a></form>
<?php require __DIR__ . '/../footer.php'; ?>