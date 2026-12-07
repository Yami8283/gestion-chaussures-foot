<?php require __DIR__ . '/../header.php'; ?>
<h1><?= $customer && isset($customer['id']) ? 'Modifier un client' : 'Nouveau client' ?></h1>

<?php if (count($errors) > 0): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php
$values = $data !== null ? $data : ($customer !== null ? $customer : ['first_name' => '', 'last_name' => '', 'email' => '', 'phone' => '', 'address' => '']);
$id = $customer !== null && isset($customer['id']) ? $customer['id'] : null;
$action = $id ? '/clients/' . $id . '/edit' : '/clients/new';
?>

<form method="post" action="<?= $action ?>">
    <p>Prenom : <input type="text" name="first_name" value="<?= htmlspecialchars($values['first_name']) ?>"></p>
    <p>Nom : <input type="text" name="last_name" value="<?= htmlspecialchars($values['last_name']) ?>"></p>
    <p>Email : <input type="text" name="email" value="<?= htmlspecialchars($values['email']) ?>"></p>
    <p>Telephone : <input type="text" name="phone" value="<?= htmlspecialchars($values['phone']) ?>"></p>
    <p>Adresse : <input type="text" name="address" value="<?= htmlspecialchars($values['address']) ?>"></p>
    <p><button type="submit">Enregistrer</button> <a href="/">Annuler</a></p>
</form>
<?php require __DIR__ . '/../footer.php'; ?>