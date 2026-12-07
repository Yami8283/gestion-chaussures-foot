<?php require __DIR__ . '/../header.php'; ?>
<h1>Liste des clients</h1>
<p>Connecte : <?= $u['name'] ?> (<?= $u['role'] ?>) — <a href="/logout">Se deconnecter</a></p>
<p><a href="/clients/new">Ajouter un client</a></p>

<?php if (count($customers) === 0): ?>
    <p>Aucun client pour le moment.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Telephone</th><th></th></tr>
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
<?php endif; ?>
<?php require __DIR__ . '/../footer.php'; ?>