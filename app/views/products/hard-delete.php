<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/products">Produits</a> &gt; <a href="/products/<?= $product['id'] ?>"><?= $product['name'] ?></a> &gt; Suppression definitive</p>
<p>Attention : cette action est irreversible.</p>
<p>Confirmer la suppression definitive de <?= $product['name'] ?> ?</p>

<form method="post" action="/products/<?= $product['id'] ?>/hard-delete">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <button type="submit">Oui, supprimer definitivement</button>

<a href="/products/<?= $product['id'] ?>" class ="btn btn-danger">Annuler</a></form>
<?php require __DIR__ . '/../footer.php'; ?>