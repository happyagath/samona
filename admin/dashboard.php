<?php

session_start();

include "../config/db.php";


if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){

header("Location: ../index.php");
exit();

}


// statistiques

$totalUsers = $conn->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn();


$totalProducts = $conn->query(
"SELECT COUNT(*) FROM products"
)->fetchColumn();


$totalCategories = $conn->query(
"SELECT COUNT(*) FROM categories"
)->fetchColumn();


$totalOrders = $conn->query(
"SELECT COUNT(*) FROM orders"
)->fetchColumn();



?>

<!DOCTYPE html>

<html>

<head>


<title>Admin Samona</title>


<meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
rel="stylesheet">


<link rel="stylesheet"
href="../assets/css/admin.css">


</head>



<body>


<div class="d-flex">



<!-- SIDEBAR -->

<div class="sidebar">


<h3 class="text-white text-center mb-4">
    Beauty market online BUTEMBO

</h3>



<a href="dashboard.php">

<i class="bi bi-speedometer2"></i>
Dashboard

</a>



<a href="products.php">

<i class="bi bi-bag"></i>
Produits

</a>



<a href="categories.php">

<i class="bi bi-grid"></i>
Catégories

</a>




<a href="users.php">

<i class="bi bi-people"></i>
Utilisateurs

</a>



<a href="messages.php">

<i class="bi bi-chat"></i>
Messages

</a>




<a href="../auth/logout.php">

<i class="bi bi-box-arrow-right"></i>
Déconnexion

</a>



</div>






<!-- CONTENU -->


<div class="content flex-grow-1">


<nav class="navbar bg-white shadow-sm p-3">


<h4>
Tableau de bord
</h4>



<span>

Bienvenue 
<b>
<?= $_SESSION['user']['username']; ?>
</b>

</span>



</nav>





<div class="container mt-4">


<div class="row g-4">





<div class="col-md-3">


<div class="card stat-card">


<i class="bi bi-people"></i>


<h5>
Clients
</h5>


<h2>
<?= $totalUsers ?>
</h2>


</div>


</div>







<div class="col-md-3">


<div class="card stat-card">


<i class="bi bi-bag-check"></i>


<h5>
Produits
</h5>


<h2>
<?= $totalProducts ?>
</h2>


</div>


</div>








<div class="col-md-3">


<div class="card stat-card">


<i class="bi bi-grid"></i>


<h5>
Catégories
</h5>


<h2>
<?= $totalCategories ?>
</h2>


</div>


</div>







<div class="col-md-3">


<div class="card stat-card">


<i class="bi bi-cart"></i>


<h5>
Commandes
</h5>


<h2>
<?= $totalOrders ?>
</h2>


</div>


</div>






</div>






<div class="row mt-5">


<div class="col-md-6">


<div class="card shadow p-4">


<h4>
Gestion Boutique
</h4>


<p>
Gérez les produits de beauté,
les accessoires vestimentaires
et les commandes clients.
</p>



<a href="products.php"
class="btn btn-dark">

Gérer les produits

</a>


</div>


</div>







<div class="col-md-6">


<div class="card shadow p-4">


<h4>
Actions rapides
</h4>



<a href="users.php"
class="btn btn-success mb-2">

Valider comptes clients

</a>



<a href="messages.php"
class="btn btn-primary">

Répondre aux clients

</a>



</div>


</div>





</div>






</div>


</div>



</div>



</body>

</html>