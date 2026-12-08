<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des produits</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/products/new">Ajouter un produit</a></p>
<?php endif; ?>

<form method="get" action="/products">
    <p>
        Recherche : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Chercher</button>
        <a href="/products">Reinitialiser</a>
    </p>
</form>

<?php if (count($products) === 0): ?>
    <p>Aucun produit ne correspond a la recherche.</p>
<?php else: ?>
    <?php
    function sortLinkProduct($label, $column, $currentSort, $currentDir, $q)
    {
        $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
        $url = '/products?sort=' . $column . '&dir=' . $newDir;
        if ($q !== '') {
            $url .= '&q=' . urlencode($q);
        }
        $arrow = '';
        if ($currentSort === $column) {
            $arrow = ($currentDir === 'asc') ? ' ▲' : ' ▼';
        }
        return '<a href="' . $url . '">' . $label . $arrow . '</a>';
    }
    ?>
    <table>
        <tr>
            <th><?= sortLinkProduct('ID', 'id', $sort, $dir, $q) ?></th>
            <th><?= sortLinkProduct('Nom', 'name', $sort, $dir, $q) ?></th>
            <th>Categorie</th>
            <th>Marque</th>
            <th><?= sortLinkProduct('Prix', 'price', $sort, $dir, $q) ?></th>
            <th><?= sortLinkProduct('Stock', 'stock', $sort, $dir, $q) ?></th>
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
                <td><a href="/products/<?= $p['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
        <p>
        <?php if ($page > 1): ?>
            <a href="/products?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Precedent</a>
        <?php endif; ?>

        Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> produits)

        <?php if ($page < $totalPages): ?>
            <a href="/products?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Suivant</a>
        <?php endif; ?>
    </p>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>