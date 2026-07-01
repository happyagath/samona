<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

$products = $conn->query("
SELECT products.*, categories.name AS category
FROM products
JOIN categories ON products.category_id = categories.id
")->fetchAll();
?>

<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<div class="d-flex justify-content-between align-items-center mb-3">

<h2>🛍 Produits</h2>

<a href="product_add.php" class="btn btn-success">
➕ Ajouter produit
</a>

</div>



<div class="card shadow p-3">


<table class="table table-hover align-middle">


<thead class="table-dark">

<tr>
<th>Image</th>
<th>Nom</th>
<th>Prix</th>
<th>Catégorie</th>
<th>Actions</th>
</tr>

</thead>



<tbody>

<?php foreach($products as $p): ?>

<tr>

<td>
<?php if(!empty($p['image'])): ?>

<img src="../assets/images/<?= $p['image']; ?>"
width="60" height="60"
style="object-fit:cover;border-radius:8px;">

<?php else: ?>

<span>Aucune image</span>

<?php endif; ?>
</td>



<td><?= $p['name']; ?></td>



<td class="text-success fw-bold">
<?= $p['price']; ?> $
</td>



<td>
<?= $p['category']; ?>
</td>



<td>


<a href="product_edit.php?id=<?= $p['id']; ?>"
class="btn btn-warning btn-sm">

✏ Modifier

</a>



<a href="product_delete.php?id=<?= $p['id']; ?>"
onclick="return confirm('Supprimer ce produit ?')"
class="btn btn-danger btn-sm">

🗑 Supprimer

</a>


</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>


<?php include "../includes/footer.php"; ?>