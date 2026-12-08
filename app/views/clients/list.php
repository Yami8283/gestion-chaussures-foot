<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des clients</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/clients/new">Ajouter un client</a></p>
<?php endif; ?>

<form method="get" action="/">
    <p>
        Recherche : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Chercher</button>
        <a href="/">Reinitialiser</a>
    </p>
</form>

<?php if (count($customers) === 0): ?>
    <p>Aucun client ne correspond a la recherche.</p>
<?php else: ?>
    <?php
    function sortLink($label, $column, $currentSort, $currentDir, $q)
    {
        $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
        $url = '/?sort=' . $column . '&dir=' . $newDir;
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
            <th><?= sortLink('ID', 'id', $sort, $dir, $q) ?></th>
            <th><?= sortLink('Nom', 'last_name', $sort, $dir, $q) ?></th>
            <th><?= sortLink('Email', 'email', $sort, $dir, $q) ?></th>
            <th>Telephone</th>
            <th></th>
        </tr>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['first_name'] . ' ' . $c['last_name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['phone'] ?></td>
                <td><a href="/clients/<?= $c['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
        <p>
        <?php if ($page > 1): ?>
            <a href="/?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Precedent</a>
        <?php endif; ?>

        Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> clients)

        <?php if ($page < $totalPages): ?>
            <a href="/?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Suivant</a>
        <?php endif; ?>
    </p>
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>