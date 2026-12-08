<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des produits</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/products/new">Ajouter un produit</a></p>
<?php endif; ?>

<?php if (count($products) === 0): ?>
    <p>Aucun produit pour le moment.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Categorie</th><th>Marque</th><th>Taille</th><th>Prix</th><th>Stock</th><th></th></tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['category_name'] ?></td>
                <td><?= $p['brand'] ?></td>
                <td><?= $p['size'] ?></td>
                <td><?= number_format($p['price'], 2) ?> EUR</td>
                <td><?= $p['stock'] ?></td>
                <td><a href="/products/<?= $p['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>