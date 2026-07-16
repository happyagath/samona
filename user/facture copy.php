<?php
session_start();
require_once("../config/db.php");

// Vérifier que la connexion existe
if (!isset($conn)) {
    die("Erreur : la connexion à la base de données n'est pas disponible.");
}

// Vérifier si une commande existe en session
if (!isset($_SESSION['commande_id'])) {
    die("Aucune facture disponible.");
}

$id = (int) $_SESSION['commande_id'];

try {

    // Récupérer la commande
    $stmt = $conn->prepare("SELECT * FROM commandes WHERE id = ?");
    $stmt->execute([$id]);

    $cmd = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cmd) {
        die("Commande introuvable.");
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Facture SAMONA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(120deg,#111,#333);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
}

.facture-box{
    width:430px;
    background:#fff;
    border-radius:15px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.35);
}

.logo{
    font-size:30px;
    font-weight:bold;
    text-align:center;
}

.badge-status{
    display:inline-block;
    padding:6px 15px;
    background:#198754;
    color:#fff;
    border-radius:20px;
    font-size:13px;
}

.info{
    margin-top:20px;
}

.info p{
    margin-bottom:10px;
}

.total{
    margin-top:20px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
    color:#dc3545;
}

.btn-print{
    margin-top:20px;
}

@media print{

    body{
        background:#fff;
    }

    .btn-print,
    .btn-retour{
        display:none;
    }

    .facture-box{
        box-shadow:none;
        border:1px solid #ccc;
    }

}

</style>

</head>

<body>

<div class="facture-box">

    <div class="logo">✨ Beauty market online BUTEMBO</div>

    <p class="text-center text-muted">
        Facture officielle
    </p>

    <div class="text-center">
        <span class="badge-status">PAYÉE</span>
    </div>

    <div class="info">

        <p>
            <strong>Facture N° :</strong>
            <?= htmlspecialchars($cmd['id']) ?>
        </p>

        <p>
            <strong>Date :</strong>
            <?= htmlspecialchars($cmd['date_commande']) ?>
        </p>

        <p>
            <strong>Mode de paiement :</strong>
            <?= isset($cmd['paiement']) ? htmlspecialchars($cmd['paiement']) : 'Non renseigné'; ?>
        </p>

    </div>

    <div class="total">
        Total : <?= number_format((float)$cmd['total'], 2, ',', ' ') ?> $
    </div>

    <p class="text-success text-center mt-3">
        ✔ Paiement confirmé avec succès.
    </p>

    <button onclick="window.print()" class="btn btn-dark w-100 btn-print">
        🖨️ Imprimer la facture
    </button>

    <a href="../index.php" class="btn btn-outline-secondary w-100 mt-2 btn-retour">
        Retour à la boutique
    </a>

</div>

</body>
</html>