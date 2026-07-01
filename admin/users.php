<?php

session_start();

include "../config/db.php";


if($_SESSION['user']['role']!="admin")
die("Accès interdit");



if(isset($_GET['activate'])){


$stmt=$conn->prepare(
"UPDATE users 
SET status='active'
WHERE id=?"
);


$stmt->execute([
$_GET['activate']
]);

}



$users=$conn->query(
"SELECT * FROM users"
)->fetchAll();


?>


<?php include "../includes/header.php"; ?>


<div class="container">


<h2>Utilisateurs</h2>



<table class="table">


<tr>

<th>Nom</th>
<th>Email</th>
<th>Rôle</th>
<th>Status</th>
<th>Action</th>


</tr>


<?php foreach($users as $u): ?>


<tr>


<td><?=$u['username']?></td>

<td><?=$u['email']?></td>

<td><?=$u['role']?></td>


<td><?=$u['status']?></td>


<td>


<?php if($u['status']=="pending"): ?>


<a class="btn btn-success"
href="?activate=<?=$u['id']?>">

Valider

</a>


<?php endif; ?>


</td>


</tr>


<?php endforeach; ?>


</table>


</div>



<?php include "../includes/footer.php"; ?>