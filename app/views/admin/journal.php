<?php require __DIR__ . '/../header.php'; ?>
<h1>Journal des actions</h1>

<form method="get" action="/admin/journal">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Action :
        <select name="action">
            <option value="">Toutes</option>
            <?php foreach ($actions as $a): ?>
                <option value="<?= $a['action'] ?>" <?= $action === $a['action'] ? 'selected' : '' ?>><?= $a['action'] ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        Utilisateur :
        <select name="user_id">
            <option value="">Tous</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= $user_id == $u['id'] ? 'selected' : '' ?>><?= $u['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        Du : <input type="date" name="date_from" value="<?= htmlspecialchars($date_from) ?>">
        Au : <input type="date" name="date_to" value="<?= htmlspecialchars($date_to) ?>">
    </p>
    <p>
        <button type="submit" class="btn">Filtrer</button>
        <a href="/admin/journal" class="btn btn-secondary">Reinitialiser</a>
    </p>
</form>

<?php if (count($logs) === 0): ?>
    <p>Aucune action ne correspond aux criteres.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Date</th><th>Utilisateur</th><th>Action</th><th>Cible</th><th>Details</th><th>IP</th></tr>
        <?php foreach ($logs as $l): ?>
            <tr>
                <td><?= $l['id'] ?></td>
                <td><?= $l['created_at'] ?></td>
                <td><?= $l['user_name'] ?? '-' ?></td>
                <td><?= $l['action'] ?></td>
                <td><?= $l['target_type'] ? $l['target_type'] . ' #' . $l['target_id'] : '-' ?></td>
                <td><?= htmlspecialchars($l['details'] ?? '') ?></td>
                <td><?= $l['ip'] ?? '-' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/admin/journal?page=<?= $page - 1 ?>&action=<?= urlencode($action) ?>&user_id=<?= urlencode($user_id) ?>&date_from=<?= urlencode($date_from) ?>&date_to=<?= urlencode($date_to) ?>" class="btn btn-secondary">Precedent</a>
    <?php else: ?>
        <span class="btn btn-secondary" style="opacity: 0.5; cursor: not-allowed;">Precedent</span>
    <?php endif; ?>

    <span>Page <?= $page ?> / <?= $totalPages ?> (<?= $total ?> entrees)</span>

    <?php if ($page < $totalPages): ?>
        <a href="/admin/journal?page=<?= $page + 1 ?>&action=<?= urlencode($action) ?>&user_id=<?= urlencode($user_id) ?>&date_from=<?= urlencode($date_from) ?>&date_to=<?= urlencode($date_to) ?>" class="btn btn-secondary">Suivant</a>
    <?php else: ?>
        <span class="btn btn-secondary" style="opacity: 0.5; cursor: not-allowed;">Suivant</span>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../footer.php'; ?>