<?php require __DIR__ . '/../header.php'; ?>
<p><a href="/products">Produits</a> &gt; <?= $product['name'] ?></p>
<h1>Fiche produit</h1>

<p><strong>ID :</strong> <?= $product['id'] ?></p>
<p><strong>Nom :</strong> <?= $product['name'] ?></p>
<p><strong>Categorie :</strong> <?= $product['category_name'] ?></p>
<p><strong>Marque :</strong> <?= $product['brand'] ?></p>
<p><strong>Taille :</strong> <?= $product['size'] ?></p>
<p><strong>Prix :</strong> <?= number_format($product['price'], 2) ?> EUR</p>
<p><strong>Stock :</strong> <?= $product['stock'] ?></p>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/products/<?= $product['id'] ?>/edit">Modifier</a></p>
    <p><a href="/products/<?= $product['id'] ?>/delete">Supprimer</a></p>
<?php endif; ?>
<?php if ($u['role'] === 'administrateur'): ?>
    <p><a href="/products/<?= $product['id'] ?>/hard-delete">Suppression definitive</a></p>
<?php endif; ?>


<p><a href="/products">Retour a la liste</a></p>
<?php require __DIR__ . '/../footer.php'; ?>