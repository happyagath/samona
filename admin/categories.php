<?php

session_start();
include "../config/db.php";


if($_SESSION['user']['role']!="admin"){
die("Accès interdit");
}


if(isset($_POST['add'])){


$stmt=$conn->prepare(
"INSERT INTO categories(name) VALUES(?)"
);


$stmt->execute([
$_POST['name']
]);

}



if(isset($_GET['delete'])){


$stmt=$conn->prepare(
"DELETE FROM categories WHERE id=?"
);


$stmt->execute([
$_GET['delete']
]);

}



$categories=$conn->query(
"SELECT * FROM categories"
)->fetchAll();


?>


<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<h2>Gestion catégories</h2>


<form method="POST">


<input class="form-control"
name="name"
placeholder="Nom catégorie">


<button class="btn btn-success mt-2"
name="add">
Ajouter
</button>


</form>



<table class="table mt-4">


<tr>
<th>ID</th>
<th>Nom</th>
<th>Action</th>
</tr>


<?php foreach($categories as $cat): ?>


<tr>

<td><?= $cat['id'] ?></td>

<td><?= $cat['name'] ?></td>


<td>

<a class="btn btn-danger"
href="?delete=<?= $cat['id'] ?>">
Supprimer
</a>

</td>

</tr>


<?php endforeach; ?>


</table>


</div>


<?php include "../includes/footer.php"; ?>