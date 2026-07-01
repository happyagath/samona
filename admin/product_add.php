<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories")->fetchAll();


if(isset($_POST['save'])){

$imageName = "";

if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

$targetDir = "../assets/images/";

$imageName = time() . "_" . basename($_FILES["image"]["name"]);

$targetFile = $targetDir . $imageName;

move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

}


$stmt = $conn->prepare("
INSERT INTO products(name,description,price,image,category_id)
VALUES(?,?,?,?,?)
");

$stmt->execute([
$_POST['name'],
$_POST['description'],
$_POST['price'],
$imageName,
$_POST['category']
]);

header("Location: products.php");
exit();

}

?>


<?php include "../includes/header.php"; ?>


<div class="container mt-4">

<h2>➕ Ajouter produit</h2>


<div class="card p-4 shadow">


<form method="POST" enctype="multipart/form-data">


<input class="form-control mb-3" name="name" placeholder="Nom du produit">

<textarea class="form-control mb-3" name="description" placeholder="Description"></textarea>

<input class="form-control mb-3" name="price" placeholder="Prix">


<!-- UPLOAD IMAGE -->
<!-- UPLOAD IMAGE STYLE FB/WHATSAPP -->
<div class="text-center mb-3">

<label for="imageUpload" style="cursor:pointer;">

<img id="preview"
src="../assets/images/default.png"
class="rounded-circle shadow"
width="140"
height="140"
style="object-fit:cover;border:3px solid #ddd;">

</label>

<input type="file"
name="image"
id="imageUpload"
style="display:none;"
accept="image/*">

<p class="mt-2 text-muted">
Clique sur l’image pour ajouter une photo
</p>

</div>


<select name="category" class="form-control mb-3">

<?php foreach($categories as $c): ?>

<option value="<?= $c['id']; ?>"><?= $c['name']; ?></option>

<?php endforeach; ?>

</select>


<button class="btn btn-success" name="save">
Enregistrer
</button>

<a href="products.php" class="btn btn-secondary">
Retour
</a>

</form>

</div>

</div>

<?php include "../includes/footer.php"; ?>



<script>

document.getElementById('imageUpload').addEventListener('change', function(event){

let reader = new FileReader();

reader.onload = function(){

document.getElementById('preview').src = reader.result;

}

reader.readAsDataURL(event.target.files[0]);

});

</script>