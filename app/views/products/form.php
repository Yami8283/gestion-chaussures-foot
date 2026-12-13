<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/products">Produits</a> &gt; <?= $product && isset($product['id']) ? 'Modifier' : 'Nouveau' ?></p>
<h1><?= $product && isset($product['id']) ? 'Modifier un produit' : 'Nouveau produit' ?></h1>

<?php
$values = $data !== null ? $data : ($product !== null ? $product : ['category_id' => '', 'name' => '', 'brand' => '', 'size' => '', 'price' => '', 'stock' => '']);
$id = $product !== null && isset($product['id']) ? $product['id'] : null;
$action = $id ? '/products/' . $id . '/edit' : '/products/new';
?>

<form method="post" action="<?= $action ?>" onsubmit="return disableButton(this)">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>
        Categorie :
        <select name="category_id">
            <option value="">-- choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($values['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= $cat['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?>
           <span class="error">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Nom :
        <input type="text" name="name" value="<?= htmlspecialchars($values['name']) ?>">
        <?php if (isset($errors['name'])): ?>
          <span class="error">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>Marque : <input type="text" name="brand" value="<?= htmlspecialchars($values['brand']) ?>"></p>
    <p>Taille : <input type="text" name="size" value="<?= htmlspecialchars($values['size']) ?>"></p>
    <p>
        Prix :
        <input type="text" name="price" value="<?= htmlspecialchars($values['price']) ?>">
        <?php if (isset($errors['price'])): ?>
            <span class="error">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p>
        Stock :
        <input type="text" name="stock" value="<?= htmlspecialchars($values['stock']) ?>">
        <?php if (isset($errors['stock'])): ?>
           <span class="error">✖ <?= $errors['name'] ?></span>
        <?php endif; ?>
    </p>
    <p><button type="submit">Enregistrer</button> <a href="<?= $id ? '/products/' . $id : '/products' ?>" class="btn btn-danger">Annuler</a></p>
</form>
<?php require __DIR__ . '/../footer.php'; ?>