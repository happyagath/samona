<?php

session_start();


if(empty($_SESSION['cart'])){

echo "Panier vide";

exit();

}


$total=0;

?>


<!DOCTYPE html>

<html>

<head>

<title>Commande</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<h2>

Confirmation commande

</h2>



<table class="table">


<tr>

<th>Produit</th>

<th>Quantité</th>

<th>Total</th>

</tr>



<?php foreach($_SESSION['cart'] as $p){


$s=$p['price']*$p['qty'];

$total += $s;


?>


<tr>

<td><?= $p['name'] ?></td>

<td><?= $p['qty'] ?></td>

<td><?= $s ?> $</td>


</tr>



<?php } ?>


</table>



<h3>

Total : <?= $total ?> $

</h3>



<a href="Paiement.php" class="btn btn-success">

Continuer vers paiement

</a>


</div>


</body>

</html>