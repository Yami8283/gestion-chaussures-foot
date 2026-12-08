<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des commandes</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'utilisateur' || $u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/orders/new">Nouvelle commande</a></p>
<?php endif; ?>

<?php if (count($orders) === 0): ?>
    <p>Aucune commande pour le moment.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Client</th><th>Statut</th><th>Total</th><th>Date</th><th></th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['first_name'] . ' ' . $o['last_name'] ?></td>
                <td><?= $o['status'] ?></td>
                <td><?= number_format($o['total'], 2) ?> EUR</td>
                <td><?= $o['created_at'] ?></td>
                <td><a href="/orders/<?= $o['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>