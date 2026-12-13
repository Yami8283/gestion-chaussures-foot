<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/products">Produits</a> &gt; <?= $product['name'] ?></p>
<h1>Fiche produit</h1>
<div class="detail-grid">
    <div class="detail-item">
        <strong>ID</strong>
        <span><?= $product['id'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Nom</strong>
        <span><?= $product['name']?></span>
    </div>
    <div class="detail-item">
        <strong>Categorie</strong>
        <span><?= $product['category_name'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Marque</strong>
        <span><?= $product['brand'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Taille</strong>
        <span><?= $product['size'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Prix</strong>
        <span><?= $product['price'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Stock</strong>
        <span><?= $product['stock'] ?></span>
    </div>
</div>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <div class="actions">
    <p class="mt-lg" ><a href="/products/<?= $product['id'] ?>/edit" class="btn">Modifier</a>
    <a href="/products/<?= $product['id'] ?>/delete" class="btn btn-secondary">Supprimer</a></p>
<?php endif; ?>
<?php if ($u['role'] === 'administrateur'): ?>
    <p class="mt-lg" ><a href="/products/<?= $product['id'] ?>/hard-delete" class="btn btn-danger">Suppression definitive</a></p>
<?php endif; ?>


<p class="mt-lg"><a href="/products" class="btn btn-secondary">Retour a la liste</a></p>
</div>
<?php require __DIR__ . '/../footer.php'; ?> 