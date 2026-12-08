<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des commandes</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'utilisateur' || $u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/orders/new">Nouvelle commande</a></p>
<?php endif; ?>

<form method="get" action="/orders">
    <p>
        Recherche (client) : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
        Statut :
        <select name="status">
            <option value="">Tous</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>draft</option>
            <option value="validated" <?= $status === 'validated' ? 'selected' : '' ?>>validated</option>
            <option value="delivered" <?= $status === 'delivered' ? 'selected' : '' ?>>delivered</option>
            <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
        </select>
        <button type="submit">Filtrer</button>
        <a href="/orders">Reinitialiser</a>
    </p>
</form>

<?php if (count($orders) === 0): ?>
    <p>Aucune commande ne correspond aux criteres.</p>
<?php else: ?>
    <?php
    function sortLinkOrder($label, $column, $currentSort, $currentDir, $q, $status)
    {
        $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
        $url = '/orders?sort=' . $column . '&dir=' . $newDir;
        if ($q !== '') {
            $url .= '&q=' . urlencode($q);
        }
        if ($status !== '') {
            $url .= '&status=' . urlencode($status);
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
            <th><?= sortLinkOrder('ID', 'id', $sort, $dir, $q, $status) ?></th>
            <th>Client</th>
            <th><?= sortLinkOrder('Statut', 'status', $sort, $dir, $q, $status) ?></th>
            <th><?= sortLinkOrder('Total', 'total', $sort, $dir, $q, $status) ?></th>
            <th><?= sortLinkOrder('Date', 'created_at', $sort, $dir, $q, $status) ?></th>
            <th></th>
        </tr>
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
        <p>
        <?php if ($page > 1): ?>
            <a href="/orders?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>">Precedent</a>
        <?php endif; ?>

        Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> commandes)

        <?php if ($page < $totalPages): ?>
            <a href="/orders?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>">Suivant</a>
        <?php endif; ?>
    </p>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>