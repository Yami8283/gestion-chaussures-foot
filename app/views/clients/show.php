<h1>Fiche client</h1>
<p><strong>ID :</strong> <?= $customer['id'] ?></p>
<p><strong>Nom :</strong> <?= $customer['first_name'] . ' ' . $customer['last_name'] ?></p>
<p><strong>Email :</strong> <?= $customer['email'] ?></p>
<p><strong>Telephone :</strong> <?= $customer['phone'] ?></p>
<p><strong>Adresse :</strong> <?= $customer['address'] ?></p>
<p><a href="/clients/<?= $customer['id'] ?>/edit">Modifier</a></p>
<p><a href="/clients/<?= $customer['id'] ?>/delete">Supprimer</a></p>
<p><a href="/">Retour a la liste</a></p>