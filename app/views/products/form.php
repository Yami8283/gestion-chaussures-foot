<?php require __DIR__ . '/../header.php'; ?>
<h1><?= $product && isset($product['id']) ? 'Modifier un produit' : 'Nouveau produit' ?></h1>

<?php if (count($errors) > 0): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php
$values = $data !== null ? $data : ($product !== null ? $product : ['category_id' => '', 'name' => '', 'brand' => '', 'size' => '', 'price' => '', 'stock' => '']);
$id = $product !== null && isset($product['id']) ? $product['id'] : null;
$action = $id ? '/products/' . $id . '/edit' : '/products/new';
?>

<form method="post" action="<?= $action ?>">
    <p>Categorie :
        <select name="category_id">
            <option value="">-- choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($values['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= $cat['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Nom : <input type="text" name="name" value="<?= htmlspecialchars($values['name']) ?>"></p>
    <p>Marque : <input type="text" name="brand" value="<?= htmlspecialchars($values['brand']) ?>"></p>
    <p>Taille : <input type="text" name="size" value="<?= htmlspecialchars($values['size']) ?>"></p>
    <p>Prix : <input type="text" name="price" value="<?= htmlspecialchars($values['price']) ?>"></p>
    <p>Stock : <input type="text" name="stock" value="<?= htmlspecialchars($values['stock']) ?>"></p>
    <p><button type="submit">Enregistrer</button> <a href="/products">Annuler</a></p>
</form>
<?php require __DIR__ . '/../footer.php'; ?>