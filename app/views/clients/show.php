<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/" >Clients</a> &gt; <?= $customer['first_name'] . ' ' . $customer['last_name'] ?></p>
<h1>Fiche client</h1>
<div class="detail-grid">
    <div class="detail-item">
        <strong>ID</strong>
        <span><?= $customer['id'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Nom</strong>
        <span><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Email</strong>
        <span><?= $customer['email'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Telephone</strong>
        <span><?= $customer['phone'] ?></span>
    </div>
    <div class="detail-item">
        <strong>Adresse</strong>
        <span><?= $customer['address'] ?></span>
    </div>
</div>
<?php startSession(); $u = currentUser(); ?>
<?php if ($u['role'] === 'gestionnaire' || $u['role'] === 'administrateur'): ?>
    <div class="actions">
    <p class="mt-lg"><a href="/clients/1/edit" class="btn ">Modifier</a>
    <a href="/clients/<?= $customer['id'] ?>/delete" class="btn btn-secondary">Supprimer</a>
</p>
    <?php endif; ?>
<?php if ($u['role'] === 'administrateur'): ?>
    <p class="mt-lg"><a href="/clients/<?= $customer['id'] ?>/hard-delete" class="btn btn-danger">Suppression definitive</a>
</p>
<?php endif; ?>
<p class="mt-lg"><a href="/" class="btn btn-secondary"> Retour a la liste</a></p>
</div>
<?php require __DIR__ . '/../footer.php'; ?>