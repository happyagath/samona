<?php
include("../config/db.php");

$stmt = $pdo->query("SELECT * FROM produits");
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Produits Beauty market online butembo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-center">Nos Produits</h2>

<div class="row">

<?php foreach($produits as $p){ ?>

<div class="col-md-4 mt-3">

<div class="card p-3 shadow">

<h5><?= $p['name']; ?></h5>

<p><?= $p['price']; ?> $</p>

<a href="ajouter_panier.php?id=<?= $p['id']; ?>" class="btn btn-primary">
Ajouter au panier
</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>

