<?php require __DIR__ . '/../header.php'; ?>
<p><a href="/">Clients</a> &gt; <?= $customer && isset($customer['id']) ? 'Modifier' : 'Nouveau' ?></p>
<h1><?= $customer && isset($customer['id']) ? 'Modifier un client' : 'Nouveau client' ?></h1>

<?php
$values = $data !== null ? $data : ($customer !== null ? $customer : ['first_name' => '', 'last_name' => '', 'email' => '', 'phone' => '', 'address' => '']);
$id = $customer !== null && isset($customer['id']) ? $customer['id'] : null;
$action = $id ? '/clients/' . $id . '/edit' : '/clients/new';
?>

<form method="post" action="<?= $action ?>" onsubmit="return disableButton(this)">
    <p>
        Prenom :
        <input type="text" name="first_name" value="<?= htmlspecialchars($values['first_name']) ?>">
        <?php if (isset($errors['first_name'])): ?>
            <span style="color:red"><?= $errors['first_name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Nom :
        <input type="text" name="last_name" value="<?= htmlspecialchars($values['last_name']) ?>">
        <?php if (isset($errors['last_name'])): ?>
            <span style="color:red"><?= $errors['last_name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Email :
        <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>">
        <?php if (isset($errors['email'])): ?>
            <span style="color:red"><?= $errors['email'] ?></span>
        <?php endif; ?>
    </p>
    <p>Telephone : <input type="text" name="phone" value="<?= htmlspecialchars($values['phone']) ?>"></p>
    <p>Adresse : <input type="text" name="address" value="<?= htmlspecialchars($values['address']) ?>"></p>
    <p><button type="submit">Enregistrer</button> <a href="/">Annuler</a></p>
</form>

<script>
function disableButton(form) {
    var btn = form.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Envoi...';
    }
    return true;
}
</script>

<?php require __DIR__ . '/../footer.php'; ?>