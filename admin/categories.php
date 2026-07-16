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

    $id = (int)$_GET['delete'];

    // Vérifier s'il existe des produits liés à cette catégorie
    $check = $conn->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $check->execute([$id]);
    $hasProducts = $check->fetchColumn();

    if($hasProducts > 0){
        $msg = "Impossible de supprimer : des produits existent dans cette catégorie.";
        $msg_type = "danger";
    } else {
        $stmt = $conn->prepare(
            "DELETE FROM categories WHERE id=?"
        );

        if($stmt->execute([$id])){
            $msg = "Catégorie supprimée avec succès.";
            $msg_type = "success";
        } else {
            $msg = "Erreur lors de la suppression de la catégorie.";
            $msg_type = "danger";
        }
    }

}


$categories=$conn->query(
"SELECT * FROM categories"
)->fetchAll();


?>


<?php include "../includes/header.php"; ?>


<div class="container mt-4">

<?php if(isset($msg)): ?>
    <div class="alert alert-<?= isset($msg_type) ? $msg_type : 'info' ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if(isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
    <div class="alert alert-success">Catégorie mise à jour avec succès.</div>
<?php endif; ?>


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
    <a href="/SAMONA/admin/categories_edit.php?id=<?= $cat['id']; ?>" class="btn btn-warning btn-sm">
        ✏ Modifier
    </a>
    <a href="/SAMONA/admin/products.php?category=<?= $cat['id']; ?>" class="btn btn-info btn-sm">
        👁️ Voir produits
    </a>
</td>

<td>

<a class="btn btn-danger"
href="/SAMONA/admin/categories.php?delete=<?= $cat['id'] ?>"
onclick="return confirm('Confirmer la suppression de cette catégorie ?');">
Supprimer
</a>

</td>

</tr>


<?php endforeach; ?>


</table>


</div>


<?php include "../includes/footer.php"; ?>