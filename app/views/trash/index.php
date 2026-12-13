<?php require __DIR__ . '/../header.php'; ?>
<h1>Corbeille</h1>

<h2>Clients supprimes</h2>
<?php if (count($customers) === 0): ?>
    <p class="empty-state">Aucun client dans la corbeille.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Supprime le</th><th></th></tr>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['first_name'] . ' ' . $c['last_name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['deleted_at'] ?></td>
                <td><a href="/admin/trash/customers/<?= $c['id'] ?>/restore" class="btn btn-secondary">Restaurer</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Produits supprimes</h2>
<?php if (count($products) === 0): ?>
    <p class="empty-state">Aucun produit dans la corbeille.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Categorie</th><th>Supprime le</th><th></th></tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['category_name'] ?></td>
                <td><?= $p['deleted_at'] ?></td>
                <td><a href="/admin/trash/products/<?= $p['id'] ?>/restore" class="btn btn-secondary">Restaurer</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Commandes supprimees</h2>
<?php if (count($orders) === 0): ?>
    <p class="empty-state">Aucune commande dans la corbeille.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Client</th><th>Statut</th><th>Total</th><th>Supprime le</th><th></th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['first_name'] . ' ' . $o['last_name'] ?></td>
                <td><?= $o['status'] ?></td>
                <td><?= number_format($o['total'], 2) ?> EUR</td>
                <td><?= $o['deleted_at'] ?></td>
                <td><a href="/admin/trash/orders/<?= $o['id'] ?>/restore" class="btn btn-secondary">Restaurer</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../footer.php'; ?>