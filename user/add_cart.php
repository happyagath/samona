<?php

session_start();

include "../config/db.php";


// Vérifier connexion utilisateur

if(!isset($_SESSION['user'])){

    header("Location: ../index.php");
    exit();

}



$user_id = $_SESSION['user']['id'];

$product_id = $_GET['id'];



// Vérifier si le produit existe déjà dans le panier

$stmt=$conn->prepare(

"SELECT * FROM cart 
WHERE user_id=? AND product_id=?"

);


$stmt->execute([

$user_id,
$product_id

]);



$exist = $stmt->fetch();




if($exist){


// augmenter quantité

$stmt=$conn->prepare(

"UPDATE cart 
SET quantity = quantity + 1

WHERE user_id=? 
AND product_id=?"

);



$stmt->execute([

$user_id,
$product_id

]);



}else{


// ajouter nouveau produit


$stmt=$conn->prepare(

"INSERT INTO cart(user_id,product_id,quantity)

VALUES(?,?,?)"

);



$stmt->execute([

$user_id,
$product_id,
1

]);


}




header("Location: cart.php");

exit();


?>