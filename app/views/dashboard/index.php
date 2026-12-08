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
    <tr><th>Clients (total)</th><td><?= $customerCount ?></td></tr>
    <tr><th>Produits (total)</th><td><?= $productCount ?></td></tr>
    <tr><th>Commandes (<?= $period ?> jours)</th><td><?= $orderCount ?></td></tr>
    <tr><th>Chiffre d'affaires (<?= $period ?> jours)</th><td><?= number_format($orderTotal, 2) ?> EUR</td></tr>
</table>

<h2>Commandes par statut (<?= $period ?> jours)</h2>
<table>
    <tr><th>Statut</th><th>Nombre</th></tr>
    <tr><td>draft</td><td><?= $statusCounts['draft'] ?></td></tr>
    <tr><td>validated</td><td><?= $statusCounts['validated'] ?></td></tr>
    <tr><td>delivered</td><td><?= $statusCounts['delivered'] ?></td></tr>
    <tr><td>cancelled</td><td><?= $statusCounts['cancelled'] ?></td></tr>
</table>
<h2>Graphique : commandes par statut</h2>
<?php
$max = max($statusCounts);
if ($max === 0) {
    $max = 1;
}
?>
<div style="border:1px solid #999; padding:10px;">
    <?php foreach ($statusCounts as $label => $value): ?>
        <div style="margin:5px 0;">
            <span style="display:inline-block; width:100px;"><?= $label ?></span>
            <span style="display:inline-block; height:20px; width:<?= ($value / $max) * 300 ?>px; background:#4a90d9;"></span>
            <span><?= $value ?></span>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../footer.php'; ?>