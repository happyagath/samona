<?php

session_start();

include "../config/db.php";


if(isset($_POST['send'])){


$stmt=$conn->prepare(

"INSERT INTO messages(sender_id,message)

VALUES(?,?)"

);


$stmt->execute([

$_SESSION['user']['id'],

$_POST['message']

]);


}




$stmt=$conn->prepare(

"SELECT * FROM messages

WHERE sender_id=?

ORDER BY created_at DESC"

);


$stmt->execute([

$_SESSION['user']['id']

]);


$messages=$stmt->fetchAll();



?>



<?php include "../includes/header.php"; ?>



<div class="container mt-4">


<h2>

Contacter Paiement Beauty market online BUTEMBO

</h2>



<form method="POST">


<textarea

class="form-control"

name="message"

placeholder="Votre message..."

required></textarea>



<button

class="btn btn-dark mt-3"

name="send">

Envoyer

</button>


</form>




<hr>




<h3>

Mes conversations

</h3>




<?php foreach($messages as $m): ?>


<div class="card p-3 mb-3">


<p>

<strong>

Moi :

</strong>

<?= $m['message']; ?>

</p>



<?php if($m['reply']): ?>


<p class="text-success">

<strong>

Admin :

</strong>

<?= $m['reply']; ?>


</p>


<?php endif; ?>


</div>


<?php endforeach; ?>



</div>



<?php include "../includes/footer.php"; ?>