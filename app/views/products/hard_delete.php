<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/">Clients</a> &gt; Jean Rakoto</p>
<p>Attention : cette action est irreversible.</p>
<p>Confirmer la suppression definitive de <?= $product['name'] ?> ?</p>

<form method="post" action="/products/<?= $product['id'] ?>/hard-delete">
    <button type="submit">Oui, supprimer definitivement</button>
</form>

<p><a href="/products/<?= $product['id'] ?>">Annuler</a></p>
<?php require __DIR__ . '/../footer.php'; ?>