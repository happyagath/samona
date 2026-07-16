<?php

session_start();

include "../config/db.php";


// Vérifier connexion

if(!isset($_SESSION['user'])){

    header("Location: ../index.php");
    exit();

}



$user_id=$_SESSION['user']['id'];



// Modifier quantité

if(isset($_POST['update'])){


$cart_id=$_POST['cart_id'];

$quantity=$_POST['quantity'];



if($quantity > 0){


$stmt=$conn->prepare(

"UPDATE cart 
SET quantity=? 
WHERE id=? AND user_id=?"

);



$stmt->execute([

$quantity,
$cart_id,
$user_id

]);


}


}




// Vider panier

if(isset($_POST['clear_cart'])){


$stmt=$conn->prepare(

"DELETE FROM cart 
WHERE user_id=?"

);


$stmt->execute([

$user_id

]);


}




// Récupérer panier


$stmt=$conn->prepare(

"SELECT cart.id,

products.name,

products.price,

products.image,

cart.quantity


FROM cart


JOIN products


ON cart.product_id=products.id


WHERE cart.user_id=?"


);



$stmt->execute([

$user_id

]);


$cart=$stmt->fetchAll();



?>


<?php include "../includes/header.php"; ?>



<div class="container mt-5">


<h2 class="mb-4">

🛒 Mon panier

</h2>





<!-- Boutons navigation -->


<a href="home.php"

class="btn btn-primary mb-3">


⬅ Continuer mes achats


</a>





<?php if(count($cart)>0): ?>



<form method="POST">


<button

onclick="return confirm('Vider tout le panier ?')"

class="btn btn-danger mb-3"

name="clear_cart">


🗑 Vider le panier


</button>


</form>






<table class="table table-bordered shadow">



<tr class="table-dark">


<th>Produit</th>

<th>Prix</th>

<th>Quantité</th>

<th>Total</th>

<th>Action</th>


</tr>




<?php


$total=0;


foreach($cart as $item):


$sous_total=$item['price']*$item['quantity'];

$total += $sous_total;


?>



<tr>


<td>


<?= $item['name']; ?>


</td>



<td>


<?= $item['price']; ?> $


</td>






<td>


<form method="POST" class="d-flex">


<input type="hidden"

name="cart_id"

value="<?= $item['id']; ?>">



<input type="number"

class="form-control"

style="width:100px"

name="quantity"

value="<?= $item['quantity']; ?>"

min="1">



<button

class="btn btn-warning ms-2"

name="update">


Modifier


</button>


</form>


</td>







<td>


<?= $sous_total; ?> $


</td>






<td>


<a href="delete_cart.php?id=<?= $item['id']; ?>"

onclick="return confirm('Supprimer ce produit ?')"

class="btn btn-danger">


Supprimer


</a>


</td>



</tr>





<?php endforeach; ?>






<tr>


<td colspan="3">


<strong>Total général</strong>


</td>


<td colspan="2">


<strong>

<?= $total ?> $

</strong>


</td>


</tr>




</table>






<a href="checkout.php"

class="btn btn-success">


✅ Valider la commande


</a>






<?php else: ?>



<div class="alert alert-info">


Votre panier est vide.


</div>




<a href="home.php"

class="btn btn-dark">


Voir les produits


</a>




<?php endif; ?>





</div>





<?php include "../includes/footer.php"; ?>
<?php
// On génère le lien WhatsApp seulement si le panier contient des articles
if (count($cart) > 0) {
    $message = "Bonjour SAMONA Fashion,%0AJe souhaite commander :%0A";

    $total_wa = 0;

    // Utilisation de la variable $cart issue de la base de données au lieu de $_SESSION['cart']
    foreach($cart as $item){
        $message .= "- ".$item['name']." x ".$item['quantity']."%0A";
        $total_wa += $item['price'] * $item['quantity'];
    }

    $message .= "%0ATotal : ".$total_wa." USD";
    ?>

    <div class="container text-center mt-3 mb-5">
        <a href="https://wa.me/243838146715?text=<?=$message;?>"
        class="btn btn-success btn-lg"
        target="_blank">
        <i class="fab fa-whatsapp"></i> Confirmer la commande sur WhatsApp
        </a>
    </div>

<?php 
} 
?>