<?php
session_start();
include "../config/db.php";

// récupérer quelques produits pour le carousel
$stmt = $conn->query("SELECT image, name FROM products LIMIT 5");
$slides = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>


<div class="container mt-4">


<!-- 🎠 CAROUSEL HERO -->
<div id="samonaCarousel" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">


<div class="carousel-indicators">

<?php foreach($slides as $index => $s): ?>

<button type="button"
data-bs-target="#samonaCarousel"
data-bs-slide-to="<?= $index ?>"
class="<?= $index==0 ? 'active' : '' ?>">
</button>

<?php endforeach; ?>

</div>



<div class="carousel-inner">


<?php foreach($slides as $index => $s): ?>


<div class="carousel-item <?= $index==0 ? 'active' : '' ?>">

<img src="../assets/images/<?= $s['image']; ?>"
class="d-block w-100"
style="height:450px; object-fit:cover;">

<div class="carousel-caption d-none d-md-block">

<h3><?= $s['name']; ?></h3>

<p>Découvrez nos produits Samona</p>

</div>

</div>


<?php endforeach; ?>


</div>



<!-- boutons -->

<button class="carousel-control-prev" type="button"
data-bs-target="#samonaCarousel"
data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>



<button class="carousel-control-next" type="button"
data-bs-target="#samonaCarousel"
data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>


</div>



<!-- PRESENTATION -->
<div class="row mt-5">


<div class="col-md-4 text-center">

<h4>💄 Beauté</h4>
<p>Maquillage, soins, cosmétiques</p>

</div>



<div class="col-md-4 text-center">

<h4>👗 Mode</h4>
<p>Vêtements élégants et tendance</p>

</div>



<div class="col-md-4 text-center">

<h4>👜 Accessoires</h4>
<p>Sacs, bijoux et accessoires stylés</p>

</div>


</div>

</div>






<!-- ABOUT SECTION -->
<div class="container mt-5">


<div class="card shadow p-4 border-0">

<div class="row align-items-center">


<div class="col-md-6">

<h3>🏢 À propos Beauty market online BUTEMBO.</h3>

<p class="text-muted">
# Online Beauty Products Marketplace

## Votre destination en ligne pour la beauté, la mode et l'élégance

Découvrez une large sélection de produits de beauté, cosmétiques, parfums, perruques, bijoux, sacs, chaussures et accessoires de mode soigneusement sélectionnés pour répondre à tous vos besoins.

Profitez d'une expérience d'achat simple, rapide et sécurisée. Nous vous proposons des produits de qualité à des prix compétitifs, avec un service fiable et une livraison efficace.

**Sublimez votre beauté, affirmez votre style et faites vos achats en toute confiance sur Online Beauty Products Marketplace.**

**Boutons :**

* 🛒 Acheter maintenant
* 📦 Découvrir nos produits

</p>

<p class="text-muted">

Notre objectif est de rendre la mode et la beauté accessibles à tous,
avec des produits tendance, fiables et à prix abordables.

</p>

</div>



<div class="col-md-6">

<img src="../assets/images/1781971091_IMG-20250417-WA0015.jpg"
class="img-fluid rounded shadow"
style="height:300px; object-fit:cover;">

</div>


</div>

</div>

</div>





<!-- CONTACT SECTION -->
<div class="container mt-5 mb-5">


<div class="row">


<!-- CONTACT INFO -->
<div class="col-md-6">

<div class="card p-4 shadow border-0 h-100">

<h3>📞 Contact & Informations</h3>

<p><b>📍 Adresse :</b> Butembo, RDC</p>

<p><b>📧 Email :</b> happyagath40@gmail.com</p>

<p><b>📱 Téléphone :</b> +243 838 146 715</p>

<p><b>🕒 Horaires :</b> Lundi - Samedi (8h - 18h)</p>

</div>

</div>



<!-- FORM CONTACT -->
<div class="col-md-6">

<div class="card p-4 shadow border-0 h-100">

<h3>💬 Envoyer un message</h3>


<form method="POST" action="../user/messages.php">


<input type="text"
name="subject"
class="form-control mb-2"
placeholder="Sujet">

<textarea name="message"
class="form-control mb-2"
placeholder="Votre message"
required></textarea>


<button class="btn btn-dark w-100">
Envoyer
</button>


</form>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>