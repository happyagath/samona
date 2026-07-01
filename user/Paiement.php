<?php

session_start();

include("../config/db.php");


// Vérifier connexion

if(!isset($_SESSION['user'])){

header("Location: ../index.php");

exit();

}


// Vérifier panier

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){

echo "Panier vide";

exit();

}



$total = 0;


foreach($_SESSION['cart'] as $p){

$total += $p['price'] * $p['qty'];

}



?>


<!DOCTYPE html>

<html>

<head>


<title>Paiement Samona</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5 col-md-6">


<h2 class="text-center">

Paiement de votre commande

</h2>



<div class="card p-4 shadow">


<h4>

Total à payer :

<span class="text-danger">

<?= $total ?> $

</span>


</h4>



<form method="POST">



<label class="mt-3">

Choisir le mode de paiement

</label>


<select name="mode" class="form-control">


<option value="Mobile Money">

Mobile Money

</option>


<option value="Carte bancaire">

Carte bancaire

</option>


<option value="Paiement livraison">

Paiement à la livraison

</option>



</select>



<br>


<button name="payer"

class="btn btn-success w-100">

