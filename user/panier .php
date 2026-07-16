<?php

session_start();


if(!isset($_SESSION['cart'])){

$_SESSION['cart']=[];

}


$total=0;

?>


<!DOCTYPE html>

<html>

<head>

<title>Panier Beauty market online butembo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<h2>Mon panier</h2>


<table class="table table-bordered">


<tr>

<th>Produit</th>
<th>Prix</th>
<th>Quantité</th>
<th>Total</th>

</tr>



<?php foreach($_SESSION['cart'] as $p){


$sous_total=$p['price']*$p['qty'];

$total += $sous_total;


?>


<tr>

<td><?= $p['name']; ?></td>

<td><?= $p['price']; ?> $</td>

<td><?= $p['qty']; ?></td>

<td><?= $sous_total; ?> $</td>


</tr>


<?php } ?>



</table>


<h3>

Total : <?= $total ?> $

</h3>



<a href="commande.php" class="btn btn-primary">

Commander

</a>


</div>



</body>

</html>
