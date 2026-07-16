<?php
session_start();

include "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Panier vide";
    exit();
}

$total = 0;

foreach ($_SESSION['cart'] as $product) {
    if (isset($product['price'], $product['qty'])) {
        $total += (float) $product['price'] * (int) $product['qty'];
    }
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payer'])) {
    $mode = isset($_POST['mode']) ? trim($_POST['mode']) : "";

    if ($mode !== "") {
        $_SESSION['paiement'] = $mode;
        header("Location: checkout.php");
        exit();
    } else {
        $message = "Veuillez choisir un mode de paiement.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Beauty market online BUTEMBO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 col-md-6">
    <h2 class="text-center">Paiement de votre commande</h2>

    <div class="card p-4 shadow">
        <h4>
            Total à payer :
            <span class="text-danger"><?= number_format($total, 2, ',', ' ') ?> $</span>
        </h4>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success mt-3">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label class="mt-3">Choisir le mode de paiement</label>
            <select name="mode" class="form-control">
                <option value="Mobile Money">Mobile Money</option>
                <option value="Carte bancaire">Carte bancaire</option>
                <option value="Paiement livraison">Paiement à la livraison</option>
            </select>

            <br>
            <button type="submit" name="payer" class="btn btn-success w-100">Payer maintenant</button>
        </form>
    </div>
</div>
</body>
</html>

