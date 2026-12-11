<?php require __DIR__ . '/../header.php'; ?>
<h1>Tableau de bord</h1>

<form method="get" action="/dashboard">
    <p>Periode :
        <select name="period">
            <option value="7" <?= $period == 7 ? 'selected' : '' ?>>7 derniers jours</option>
            <option value="30" <?= $period == 30 ? 'selected' : '' ?>>30 derniers jours</option>
            <option value="90" <?= $period == 90 ? 'selected' : '' ?>>90 derniers jours</option>
            <option value="365" <?= $period == 365 ? 'selected' : '' ?>>365 derniers jours</option>
        </select>
        <button type="submit">Appliquer</button>
    </p>
</form>

<table>
    <div class="grid">
    <div class="stat">
        <div class="value"><?= $customerCount ?></div>
        <div class="label">Clients</div>
    </div>
    <div class="stat">
        <div class="value"><?= $productCount ?></div>
        <div class="label">Produits</div>
    </div>
    <div class="stat">
        <div class="value"><?= $orderCount ?></div>
        <div class="label">Commandes (<?= $period ?> j)</div>
    </div>
    <div class="stat">
        <div class="value"><?= number_format($orderTotal, 2) ?> EUR</div>
        <div class="label">Chiffre d'affaires</div>
    </div>
</div>
</table>

<h2>Commandes par statut (<?= $period ?> jours)</h2>
<table>
    <tr><th>Statut</th><th>Nombre</th></tr>
    <tr><td>draft</td><td><?= $statusCounts['draft'] ?></td></tr>
    <tr><td>validated</td><td><?= $statusCounts['validated'] ?></td></tr>
    <tr><td>delivered</td><td><?= $statusCounts['delivered'] ?></td></tr>
    <tr><td>cancelled</td><td><?= $statusCounts['cancelled'] ?></td></tr>
</table>
<h2>Alertes</h2>

<?php if (count($lowStock) > 0): ?>
    <div class="card" style="border-left: 4px solid #dc2626;">
        <p><strong>⚠ Stock bas</strong> — <?= count($lowStock) ?> produit(s) avec un stock inferieur ou egal a 5.</p>
        <ul>
            <?php foreach ($lowStock as $p): ?>
                <li><?= $p['name'] ?> — stock : <?= $p['stock'] ?></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="/products?q=" class="btn btn-secondary">Voir les produits</a></p>
    </div>
<?php endif; ?>

<?php if (count($lateOrders) > 0): ?>
    <div class="card" style="border-left: 4px solid #dc2626;">
        <p><strong>⚠ Commandes en retard</strong> — <?= count($lateOrders) ?> commande(s) non livree(s) depuis plus de 7 jours.</p>
        <ul>
            <?php foreach ($lateOrders as $o): ?>
                <li>Commande #<?= $o['id'] ?> — <?= $o['first_name'] . ' ' . $o['last_name'] ?> (<?= $o['status'] ?>)</li>
            <?php endforeach; ?>
        </ul>
        <p><a href="/orders" class="btn btn-secondary">Voir les commandes</a></p>
    </div>
<?php endif; ?>

<?php if (count($lowStock) === 0 && count($lateOrders) === 0): ?>
    <p>Aucune alerte pour le moment.</p>
<?php endif; ?>
<h2>Commandes par statut</h2>
<div class="card">
    <?php foreach ($statusCounts as $label => $value): ?>
        <div style="margin:8px 0;">
            <span style="display:inline-block; width:100px;"><?= $label ?></span>
            <span class="bar" style="display:inline-block; width:<?= ($value / max(1, max($statusCounts))) * 300 ?>px;"></span>
            <span><?= $value ?></span>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../footer.php'; ?>