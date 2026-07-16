<?php

include "../config/db.php";


$message="";


if(isset($_POST['register'])){


$username = htmlspecialchars($_POST['username']);

$email = htmlspecialchars($_POST['email']);

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);



$stmt=$conn->prepare(

"INSERT INTO users(username,email,password)

VALUES(?,?,?)"

);



if($stmt->execute([

$username,
$email,
$password

])){


$message="Compte créé avec succès. Attendez la validation de l'administrateur.";


}



}



?>


<!DOCTYPE html>

<html>


<head>


<meta charset="UTF-8">


<title>Inscription - Beauty market online BUTEMBO</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"

rel="stylesheet">



<link rel="stylesheet"

href="../assets/css/style.css">



</head>



<body class="register-body">





<div class="container">



<div class="row justify-content-center mt-5">



<div class="col-md-5">





<div class="card shadow-lg p-4 register-card">



<h2 class="text-center mb-3">


✨ Beauty market online BUTEMBO

</h2>




<h4 class="text-center mb-4">


Créer un compte


</h4>




<?php if($message!=""): ?>


<div class="alert alert-success text-center">


<?= $message ?>


</div>



<?php endif; ?>







<form method="POST">





<label>

Nom utilisateur

</label>


<input

class="form-control mb-3"

type="text"

name="username"

placeholder="Votre nom"

required>






<label>

Adresse Email

</label>


<input

class="form-control mb-3"

type="email"

name="email"

placeholder="exemple@gmail.com"

required>








<label>

Mot de passe

</label>


<input

class="form-control mb-3"

type="password"

name="password"

placeholder="Mot de passe"

required>






<button

class="btn btn-dark w-100"

name="register">


S'inscrire


</button>




</form>







<div class="text-center mt-3">


Vous avez déjà un compte ?


<a href="../index.php">

Se connecter

</a>



</div>





</div>





</div>



</div>



</div>





</body>


</html>