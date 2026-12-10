<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/orders">Commandes</a> &gt; Commande #<?= $order['id'] ?></p>
<h1>Commande #<?= $order['id'] ?></h1>

<p><strong>Client :</strong> <?= $order['first_name'] . ' ' . $order['last_name'] ?></p>
<p><strong>Statut :</strong> <?= $order['status'] ?></p>
<p><strong>Total :</strong> <?= number_format($order['total'], 2) ?> EUR</p>
<p><strong>Date :</strong> <?= $order['created_at'] ?></p>

<h2>Lignes</h2>
<div class="table-wrapper">
<table>
    <tr><th>Produit</th><th>Quantite</th><th>Prix unitaire</th><th>Sous-total</th></tr>
    <?php foreach ($lines as $l): ?>
        <tr>
            <td><?= $l['product_name'] ?></td>
            <td><?= $l['quantity'] ?></td>
            <td><?= number_format($l['unit_price'], 2) ?> EUR</td>
            <td><?= number_format($l['quantity'] * $l['unit_price'], 2) ?> EUR</td>
        </tr>
    <?php endforeach; ?>
</table>
    </div>
<p class="mt-lg"><a href="/orders/<?= $order['id'] ?>/status" class="btn">Changer le statut</a></p>
<p class="mt-lg"><a href="/orders" class="btn btn-secondary">Retour a la liste</a></p>
<?php require __DIR__ . '/../footer.php'; ?>