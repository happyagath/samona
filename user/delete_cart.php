<?php

session_start();

include "../config/db.php";


if(!isset($_SESSION['user'])){

header("Location: ../index.php");

exit();

}



$id=$_GET['id'];



$stmt=$conn->prepare(

"DELETE FROM cart WHERE id=?"

);


$stmt->execute([$id]);



header("Location: cart.php");


exit();

?>