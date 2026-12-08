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