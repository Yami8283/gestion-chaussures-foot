<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/orders">Commandes</a> &gt; <a href="/orders/<?= $order['id'] ?>">Commande #<?= $order['id'] ?></a> &gt; Changer le statut</p>
<h1>Changer le statut de la commande #<?= $order['id'] ?></h1>

<p>Statut actuel : <strong><?= $order['status'] ?></strong></p>

<form method="post" action="/orders/<?= $order['id'] ?>/status">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>Nouveau statut :
        <select name="status">
            <option value="draft">draft</option>
            <option value="validated">validated</option>
            <option value="delivered">delivered</option>
            <?php if ($isManager): ?>
                <option value="cancelled">cancelled</option>
            <?php endif; ?>
        </select>
    </p>
    <p><button type="submit">Changer</button> <a href="/orders/<?= $order['id'] ?>" class="btn btn-danger">Annuler</a></p>
</form>

<?php require __DIR__ . '/../footer.php'; ?>