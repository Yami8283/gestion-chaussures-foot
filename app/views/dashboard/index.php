<?php require __DIR__ . '/../header.php'; ?>
<h1>Tableau de bord</h1>

<table>
    <tr><th>Clients</th><td><?= $customerCount ?></td></tr>
    <tr><th>Produits</th><td><?= $productCount ?></td></tr>
    <tr><th>Commandes</th><td><?= $orderCount ?></td></tr>
    <tr><th>Chiffre d'affaires</th><td><?= number_format($orderTotal, 2) ?> EUR</td></tr>
</table>
<?php require __DIR__ . '/../footer.php'; ?>