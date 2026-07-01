<?php

session_start();
include "../config/db.php";

if(!isset($_GET['id'])){
    header("Location: home.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product){
    die("Produit introuvable");
}

?>

<?php include "../includes/header.php"; ?>


<div class="container mt-5">


<div class="row">


<!-- IMAGE -->
<div class="col-md-6">

<img src="../assets/images/<?= $product['image']; ?>"
class="img-fluid rounded shadow">

</div>



<!-- INFO -->
<div class="col-md-6">

<h2><?= $product['name']; ?></h2>

<h4 class="text-success">
<?= $product['price']; ?> $
</h4>


<p class="mt-3">
<?= $product['description']; ?>
</p>



<!-- BOUTON AJOUT -->
<a href="add_cart.php?id=<?= $product['id']; ?>"
class="btn btn-success btn-lg mt-3">

🛒 Ajouter au panier

</a>



<a href="cart.php"
class="btn btn-dark btn-lg mt-3">

Voir panier

</a>

</div>

</div>

</div>


<?php include "../includes/footer.php"; ?>