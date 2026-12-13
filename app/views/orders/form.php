<?php require __DIR__ . '/../header.php'; ?>
<p class="breadcrumb"><a href="/orders">Commandes</a> &gt; Nouvelle commande</p>
<h1>Nouvelle commande</h1>

<?php if (count($errors) > 0): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="/orders/new" id="order-form">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    <p>Client :
        <select name="customer_id">
            <option value="">-- choisir --</option>
            <?php foreach ($customers as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['first_name'] . ' ' . $c['last_name'] ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <h2>Lignes</h2>
    <table id="lines-table">
        <tr><th>Produit</th><th>Quantite</th><th>Prix unitaire</th><th></th></tr>
    </table>

    <p><button type="button" onclick="addLine()">Ajouter une ligne</button></p>
    <p><strong>Total estime :</strong> <span id="total">0.00</span> EUR</p>

    <p><button type="submit">Enregistrer</button> <a href="/orders" class="btn btn-danger">Annuler</a></p>
</form>

<script>
var products = <?= json_encode($products) ?>;

function addLine() {
    var table = document.getElementById('lines-table');
    var row = table.insertRow(-1);

    var cellProduct = row.insertCell(0);
    var select = document.createElement('select');
    select.name = 'product_id[]';
    select.onchange = updateTotal;
    var opt = document.createElement('option');
    opt.value = '';
    opt.text = '-- choisir --';
    select.appendChild(opt);
    for (var i = 0; i < products.length; i++) {
        var o = document.createElement('option');
        o.value = products[i].id;
        o.text = products[i].name + ' (' + products[i].price + ' EUR)';
        o.setAttribute('data-price', products[i].price);
        select.appendChild(o);
    }
    cellProduct.appendChild(select);

    var cellQty = row.insertCell(1);
    var qty = document.createElement('input');
    qty.type = 'number';
    qty.name = 'quantity[]';
    qty.value = '1';
    qty.min = '1';
    qty.onchange = updateTotal;
    qty.oninput = updateTotal;
    cellQty.appendChild(qty);

    var cellPrice = row.insertCell(2);
    cellPrice.className = 'line-price';
    cellPrice.textContent = '0.00';

    var cellRemove = row.insertCell(3);
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = 'Retirer';
    btn.onclick = function () { row.remove(); updateTotal(); };
    cellRemove.appendChild(btn);

    updateTotal();
}

function updateTotal() {
    var table = document.getElementById('lines-table');
    var total = 0;
    for (var i = 1; i < table.rows.length; i++) {
        var row = table.rows[i];
        var select = row.cells[0].querySelector('select');
        var qty = parseFloat(row.cells[1].querySelector('input').value) || 0;
        var price = 0;
        if (select.value !== '') {
            var opt = select.options[select.selectedIndex];
            price = parseFloat(opt.getAttribute('data-price')) || 0;
        }
        row.cells[2].textContent = (qty * price).toFixed(2);
        total += qty * price;
    }
    document.getElementById('total').textContent = total.toFixed(2);
}
</script>

<?php require __DIR__ . '/../footer.php'; ?>