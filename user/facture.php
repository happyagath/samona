<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['commande_id'])){
    echo "Aucune facture disponible";
    exit();
}

$id = $_SESSION['commande_id'];

$stmt = $conn->prepare("SELECT * FROM commandes WHERE id = ?");
$stmt->execute([$id]);
$cmd = $stmt->fetch();

if(!$cmd){
    echo "Commande introuvable";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Facture SAMONA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(120deg, #111, #333);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial;
}

.facture-box{
    width: 420px;
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0px 10px 30px rgba(0,0,0,0.4);
    text-align: center;
}

.logo{
    font-size: 28px;
    font-weight: bold;
    color: black;
}

.badge-status{
    padding: 5px 12px;
    border-radius: 20px;
    background: green;
    color: white;
    font-size: 12px;
}

.info{
    text-align: left;
    margin-top: 20px;
}

.total{
    font-size: 22px;
    font-weight: bold;
    color: #e63946;
    margin-top: 15px;
}

.btn-print{
    margin-top: 20px;
}
</style>

</head>

<body>

<div class="facture-box">

    <div class="logo">✨ SAMONA</div>
    <p class="text-muted">Facture officielle</p>

    <span class="badge-status">PAYÉE</span>

    <div class="info mt-4">

        <p><strong>Facture N°:</strong> <?= $cmd['id']; ?></p>
        <p><strong>Date:</strong> <?= $cmd['date_commande']; ?></p>
        <p><strong>Mode de paiement:</strong> <?= $cmd['paiement']; ?></p>

    </div>

    <div class="total">
        Total: <?= $cmd['total']; ?> $
    </div>

    <p class="text-success mt-3">
        ✔ Paiement confirmé avec succès
    </p>

    <button onclick="window.print()" class="btn btn-dark btn-print w-100">
        Imprimer la facture
    </button>

    <a href="../index.php" class="btn btn-outline-secondary w-100 mt-2">
        Retour à la boutique
    </a>

</div>

</body>

</html>