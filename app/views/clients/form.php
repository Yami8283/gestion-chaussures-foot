<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/">Clients</a> &gt; <?= $customer && isset($customer['id']) ? 'Modifier' : 'Nouveau' ?></p>
<h1><?= $customer && isset($customer['id']) ? 'Modifier un client' : 'Nouveau client' ?></h1>

<?php
$values = $data !== null ? $data : ($customer !== null ? $customer : ['first_name' => '', 'last_name' => '', 'email' => '', 'phone' => '', 'address' => '']);
$id = $customer !== null && isset($customer['id']) ? $customer['id'] : null;
$action = $id ? '/clients/' . $id . '/edit' : '/clients/new';
?>

<form method="post" action="<?= $action ?>" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Prenom :
        <input type="text" name="first_name" value="<?= htmlspecialchars($values['first_name']) ?>">
        <?php if (isset($errors['first_name'])): ?>
            <span class="error">✖ <?= $errors['first_name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Nom :
        <input type="text" name="last_name" value="<?= htmlspecialchars($values['last_name']) ?>">
        <?php if (isset($errors['last_name'])): ?>
            <span class="error">✖ <?= $errors['last_name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>">
        <?php if (isset($errors['email'])): ?>
           <span class="error">✖ <?= $errors['email'] ?></span>
        <?php endif; ?>
    </p>
    <p>Telephone : <input type="text" name="phone" value="<?= htmlspecialchars($values['phone']) ?>"></p>
    <p>Adresse : <input type="text" name="address" value="<?= htmlspecialchars($values['address']) ?>"></p>
    <p><button type="submit" class="btn">Enregistrer</button> <a href="<?= $id ? '/clients/' . $id : '/' ?>" class="btn btn-danger">Annuler</a></p>
</form>
<?php require __DIR__ . '/../footer.php'; ?>