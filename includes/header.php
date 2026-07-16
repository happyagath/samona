<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Beauty market online BUTEMBO</title>

<meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm px-3">


<div class="container-fluid">


<!-- LOGO -->
<a class="navbar-brand fw-bold" href="../user/home.php">
🛍Beauty market online BUTEMBO
</a>



<!-- bouton mobile -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSamona">
<span class="navbar-toggler-icon"></span>
</button>



<!-- MENU -->
<div class="collapse navbar-collapse" id="navbarSamona">


<ul class="navbar-nav me-auto mb-2 mb-lg-0">


<li class="nav-item">
<a class="nav-link" href="../user/home.php">
🏠 Acceuil
</a>
</li>


<li class="nav-item">
<a class="nav-link" href="../user/shop.php">
🛍 Boutique
</a>
</li>



<li class="nav-item">
<a class="nav-link" href="../user/cart.php">
🛒 Panier
</a>
</li>



<li class="nav-item">
<?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] != "admin"): ?>

<li class="nav-item">
<a class="nav-link" href="../user/messages.php">
💬 Messages
</a>
</li>

<?php endif; ?>
</li>



</ul>



<!-- DROITE -->
<div class="d-flex align-items-center gap-2">


<span class="text-white small">
👤 <?= $_SESSION['user']['username'] ?? 'Visiteur'; ?>
</span>






<?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] == "admin"): ?>

<li class="nav-item">

<a class="btn btn-warning btn-sm me-2"
href="../admin/dashboard.php">

🛠 Administration

</a>

</li>

<?php endif; ?>







<a class="btn btn-outline-light btn-sm"
href="../auth/logout.php">

<i class="bi bi-box-arrow-right"></i>
Déconnexion

</a>

</div>



</div>

</div>

</nav>