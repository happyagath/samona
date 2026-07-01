<?php

session_start();

include "../config/db.php";


$user=$_SESSION['user']['id'];



$stmt=$conn->prepare(

"SELECT products.*,cart.quantity
FROM cart
JOIN products
ON cart.product_id=products.id
WHERE cart.user_id=?"

);


$stmt->execute([$user]);


$cart=$stmt->fetchAll();


$total=0;


foreach($cart as $item){

$total += $item['price']*$item['quantity'];

}



$stmt=$conn->prepare(

"INSERT INTO orders(user_id,total)
VALUES(?,?)"

);


$stmt->execute([
$user,
$total
]);



$order_id=$conn->lastInsertId();



foreach($cart as $item){


$stmt=$conn->prepare(

"INSERT INTO order_items
(order_id,product_name,price,quantity)
VALUES(?,?,?,?)"

);


$stmt->execute([

$order_id,
$item['name'],
$item['price'],
$item['quantity']

]);

}



?>


<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<h2>Facture Samona</h2>


<p>
Client :
<?= $_SESSION['user']['username'] ?>
</p>


<h4>Total :
<?= $total ?> $
</h4>


<p>
Merci pour votre achat.
</p>


</div>


<?php include "../includes/footer.php"; ?>


<?php

session_start();

include("../config/db.php");



$user_id=$_SESSION['user']['id'];

$total=$_SESSION['total'];

$mode=$_SESSION['paiement'];



// création commande


$stmt=$pdo->prepare(

"INSERT INTO commandes
(user_id,total,paiement,statut)

VALUES(?,?,?,?)"

);


$stmt->execute([

$user_id,

$total,

$mode,

"Payé"

]);



$id_commande=$pdo->lastInsertId();




// enregistrer produits


foreach($_SESSION['cart'] as $id=>$p){


$stmt=$pdo->prepare(

"INSERT INTO commande_items

(commande_id,produit_id,quantite,prix)

VALUES(?,?,?,?)"

);



$stmt->execute([

$id_commande,

$id,

$p['qty'],

$p['price']

]);


}




$_SESSION['commande']=$id_commande;



unset($_SESSION['cart']);



header("Location: facture.php");

exit();


?>

<?php

session_start();

include("../config/db.php");


$user=$_SESSION['user']['id'];

$total=$_SESSION['total'];

$mode=$_SESSION['mode_paiement'];



$sql=$pdo->prepare(

"INSERT INTO commandes
(user_id,total,paiement,statut)

VALUES(?,?,?,?)"

);



$sql->execute([

$user,

$total,

$mode,

"Payée"

]);



$id=$pdo->lastInsertId();



$_SESSION['commande_id']=$id;



unset($_SESSION['cart']);



header("Location:facture.php");

exit();

?>