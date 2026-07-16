<?php

session_start();

include "../config/db.php";


// Vérification admin

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){

    header("Location: ../index.php");
    exit();

}



// Réponse admin

if(isset($_POST['reply'])){


$message_id = $_POST['message_id'];

$reply = $_POST['reply_text'];



$stmt = $conn->prepare(

"UPDATE messages 
SET reply=? 
WHERE id=?"

);


$stmt->execute([

$reply,
$message_id

]);


}




// Récupération messages clients


$stmt = $conn->prepare(

"SELECT messages.*, users.username, users.email

FROM messages

JOIN users

ON messages.sender_id = users.id

ORDER BY messages.created_at DESC"

);


$stmt->execute();


$messages=$stmt->fetchAll();



?>



<!DOCTYPE html>

<html>

<head>


<title>Messages - Beauty market online BUTEMBO</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
rel="stylesheet">


<link rel="stylesheet"
href="../assets/css/admin.css">


</head>



<body>



<div class="d-flex">



<!-- MENU -->


<div class="sidebar">


<h3 class="text-white text-center">

Samona Admin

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



<nav class="navbar bg-white shadow p-3">


<h4>

Messages clients

</h4>


</nav>





<div class="container mt-4">



<h3>

Boîte de réception

</h3>




<?php foreach($messages as $msg): ?>



<div class="card shadow mb-4">


<div class="card-body">


<h5>

Client :
<?= $msg['username']; ?>

</h5>



<p>

Email :

<?= $msg['email']; ?>

</p>




<div class="alert alert-secondary">


<?= $msg['message']; ?>


</div>





<?php if($msg['reply'] != NULL): ?>


<div class="alert alert-success">


<strong>

Réponse admin :

</strong>


<?= $msg['reply']; ?>


</div>



<?php else: ?>



<form method="POST">


<input type="hidden"
name="message_id"
value="<?= $msg['id']; ?>">



<textarea

class="form-control mb-3"

name="reply_text"

placeholder="Votre réponse..."

required></textarea>




<button

class="btn btn-primary"

name="reply">


Envoyer la réponse


</button>



</form>



<?php endif; ?>




</div>


</div>




<?php endforeach; ?>




</div>



</div>



</div>



</body>

</html>