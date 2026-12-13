<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des produits</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/products/new" class="btn">Ajouter un produit</a></p>
<?php endif; ?>

<form method="get" action="/products">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Recherche : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Chercher</button>
        <a href="/products" class="btn btn-secondary">Reinitialiser</a>
    </p>
</form>

<?php if (count($products) === 0): ?>
    <p>Aucun produit ne correspond a la recherche.</p>
<?php else: ?>
    <div class="table-wrapper">
    <table>
        <tr>
            <th><?= sortLink('/products', 'ID', 'id', $sort, $dir, ['q' => $q]) ?></th>
            <th><?= sortLink('/products', 'Nom', 'name', $sort, $dir, ['q' => $q]) ?></th>
            <th>Categorie</th>
            <th>Marque</th>
            <th><?= sortLink('/products', 'Prix', 'price', $sort, $dir, ['q' => $q]) ?></th>
            <th><?= sortLink('/products', 'Stock', 'stock', $sort, $dir, ['q' => $q]) ?></th>
            <th></th>
        </tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['category_name'] ?></td>
                <td><?= $p['brand'] ?></td>
                <td><?= number_format($p['price'], 2) ?> EUR</td>
                <td><?= $p['stock'] ?></td>
                <td><a href="/products/<?= $p['id'] ?>" class="btn btn-secondary">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
     <div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/products?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Precedent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> clients)</span>
    <?php if ($page < $totalPages): ?>
        <a href="/products?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Suivant</a>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>