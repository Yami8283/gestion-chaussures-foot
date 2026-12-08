<?php require __DIR__ . '/../header.php'; ?>
<p><a href="/products">Produits</a> &gt; <a href="/products/<?= $product['id'] ?>"><?= $product['name'] ?></a> &gt; Supprimer</p>
<h1>Suppression definitive</h1>
<p>Attention : cette action est irreversible.</p>
<p>Confirmer la suppression definitive de <?= $product['name'] ?> ?</p>

<form method="post" action="/products/<?= $product['id'] ?>/hard-delete">
    <button type="submit">Oui, supprimer definitivement</button>
</form>

<p><a href="/products/<?= $product['id'] ?>">Annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>