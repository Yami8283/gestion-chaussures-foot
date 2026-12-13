<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des clients</h1>

<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <p><a href="/clients/new" class="btn ">Ajouter un client</a></p>
<?php endif; ?>

<form method="get" action="/">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Recherche : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
       <button type="submit" class="btn">chercher</button>
        <a href="/" class="btn btn-secondary"> Reinitialiser</a>
    </p>
</form>

<?php if (count($customers) === 0): ?>
    <p>Aucun client ne correspond a la recherche.</p>
<?php else: ?>
    <div class="table-wrapper">
    <table>
        <tr>
            <th><?= sortLink('/', 'ID', 'id', $sort, $dir, ['q' => $q]) ?></th>
            <th><?= sortLink('/', 'Nom', 'last_name', $sort, $dir, ['q' => $q]) ?></th>
            <th><?= sortLink('/', 'Email', 'email', $sort, $dir, ['q' => $q]) ?></th>
            <th>Telephone</th>
            <th></th>
        </tr>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['first_name'] . ' ' . $c['last_name'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['phone'] ?></td>
                <td><a href="/clients/<?= $c['id'] ?>" class="btn btn-secondary ">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
        </div>
    <div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/?page=<?= $page - 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Precedent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> clients)</span>
    <?php if ($page < $totalPages): ?>
        <a href="/?page=<?= $page + 1 ?>&sort=<?= $sort ?>&dir=<?= $dir ?>&q=<?= urlencode($q) ?>">Suivant</a>
    <?php endif; ?>
</div>
       
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>