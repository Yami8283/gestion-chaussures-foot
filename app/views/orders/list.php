<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des commandes</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'utilisateur' || $u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/orders/new" class="btn">Nouvelle commande</a></p>
<?php endif; ?>

<form method="get" action="/orders">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Recherche (client) : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
    </p>
    <p>
        Statut :
        <select name="status">
            <option value="">Tous</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>draft</option>
            <option value="validated" <?= $status === 'validated' ? 'selected' : '' ?>>validated</option>
            <option value="delivered" <?= $status === 'delivered' ? 'selected' : '' ?>>delivered</option>
            <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
        </select>
    </p>
    <p>
        Du : <input type="date" name="date_from" value="<?= htmlspecialchars($date_from) ?>">
        Au : <input type="date" name="date_to" value="<?= htmlspecialchars($date_to) ?>">
    </p>
    <p>
        <button type="submit" class="btn">Filtrer</button>
        <a href="/orders" class="btn btn-secondary">Reinitialiser</a>
    </p>
</form>

<?php if (count($orders) === 0): ?>
    <p>Aucune commande ne correspond aux criteres.</p>
<?php else: ?>
    <table>
        <tr>
            <th><?= sortLink('/orders', 'ID', 'id', $sort, $dir, ['q' => $q, 'status' => $status, 'date_from' => $date_from, 'date_to' => $date_to]) ?></th>
            <th>Client</th>
            <th><?= sortLink('/orders', 'Statut', 'status', $sort, $dir, ['q' => $q, 'status' => $status, 'date_from' => $date_from, 'date_to' => $date_to]) ?></th>
            <th><?= sortLink('/orders', 'Total', 'total', $sort, $dir, ['q' => $q, 'status' => $status, 'date_from' => $date_from, 'date_to' => $date_to]) ?></th>
            <th><?= sortLink('/orders', 'Date', 'created_at', $sort, $dir, ['q' => $q, 'status' => $status, 'date_from' => $date_from, 'date_to' => $date_to]) ?></th>
            <th></th>
        </tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['first_name'] . ' ' . $o['last_name'] ?></td>
                <td><?= $o['status'] ?></td>
                <td><?= number_format($o['total'], 2) ?> EUR</td>
                <td><?= $o['created_at'] ?></td>
                <td><a href="/orders/<?= $o['id'] ?>" class="btn btn-secondary">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="/orders?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>&date_from=<?= urlencode($date_from) ?>&date_to=<?= urlencode($date_to) ?>">Precedent</a>
        <?php endif; ?>
        <span>Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> commandes)</span>
        <?php if ($page < $totalPages): ?>
            <a href="/orders?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>&date_from=<?= urlencode($date_from) ?>&date_to=<?= urlencode($date_to) ?>">Suivant</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>