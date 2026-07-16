<?php
session_start();
include "../config/db.php";

$categories = $conn->query("SELECT * FROM categories")->fetchAll();
$products = $conn->query("SELECT * FROM products")->fetchAll();
?>

<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<h2 class="mb-4">🛍 Beauty market online butembo</h2>



<!-- 🔎 SEARCH + FILTER -->
<div class="row mb-4">


<!-- SEARCH -->
<div class="col-md-6">

<input type="text"
id="search"
class="form-control"
placeholder="🔎 Rechercher un produit...">

</div>




<!-- FILTER -->
<div class="col-md-6">

<select id="filter"
class="form-control">

<option value="all">Toutes les catégories</option>

<?php foreach($categories as $c): ?>

<option value="<?= $c['id']; ?>">
<?= $c['name']; ?>
</option>

<?php endforeach; ?>

</select>

</div>

</div>



<!-- PRODUCTS -->
<div class="row g-4" id="product-list">


<?php foreach($products as $p): ?>


<div class="col-md-4 product-item"
data-name="<?= strtolower($p['name']); ?>"
data-category="<?= $p['category_id']; ?>">


<div class="card product-card shadow-sm h-100">


<img src="../assets/images/<?= $p['image']; ?>"
class="card-img-top"
style="height:250px; object-fit:cover;">



<div class="card-body d-flex flex-column">


<h5><?= $p['name']; ?></h5>


<p class="text-muted">
<?= substr($p['description'],0,80); ?>...
</p>


<h4 class="text-success">
<?= $p['price']; ?> $
</h4>



<div class="mt-auto d-flex justify-content-between">


<a href="add_cart.php?id=<?= $p['id']; ?>"
class="btn btn-success btn-sm">

🛒 Ajouter

</a>



<a href="product_details.php?id=<?= $p['id']; ?>"
class="btn btn-dark btn-sm">

👁 Détails

</a>


</div>


</div>

</div>

</div>


<?php endforeach; ?>


</div>

</div>



<?php include "../includes/footer.php"; ?>


<script>

const search = document.getElementById("search");
const filter = document.getElementById("filter");
const products = document.querySelectorAll(".product-item");


// filtre dynamique
function filterProducts(){

let text = search.value.toLowerCase();
let category = filter.value;


products.forEach(p => {

let name = p.dataset.name;
let cat = p.dataset.category;


let matchSearch = name.includes(text);
let matchCategory = (category === "all" || cat === category);


if(matchSearch && matchCategory){
p.style.display = "block";
}else{
p.style.display = "none";
}

});

}


search.addEventListener("keyup", filterProducts);
filter.addEventListener("change", filterProducts);

</script>
<?php
include("../config/db.php");

$categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
?>
<a href="https://wa.me/243838146715?text=Bonjour,%20je%20veux%20acheter%20le%20produit%20<?= urlencode($produit['nom']); ?>"
class="btn btn-success"
target="_blank">
<i class="fab fa-whatsapp"></i> Commander via WhatsApp
</a>