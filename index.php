<?php
session_start();

if(isset($_SESSION['user'])){

    if($_SESSION['user']['role']=="admin"){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: user/home.php");
    }
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Beauty market online butembo</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


<div class="container mt-5">

<div class="card shadow p-4 col-md-5 mx-auto">

<h2 class="text-center">Beauty market online butembo</h2>

<form action="auth/login.php" method="POST">


<input class="form-control mb-3"
type="email"
name="email"
placeholder="Email">


<input class="form-control mb-3"
type="password"
name="password"
placeholder="Mot de passe">


<button class="btn btn-dark w-100"
name="login">
Connexion
</button>


</form>


<p class="text-center mt-3">

Pas encore inscrit ?

<a href="auth/register.php">
Créer un compte
</a>

</p>


</div>

</div>

</body>
</html>
