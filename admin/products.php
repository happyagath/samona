<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

// 1. Récupérer TOUTES les catégories pour le menu déroulant
$catQuery = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$allCategories = $catQuery->fetchAll();

// 2. Initialisation des variables de recherche et filtrage
$whereClauses = [];
$params = [];
$currentCategory = null;
$searchWord = "";

// Filtre par catégorie
if(isset($_GET['category']) && is_numeric($_GET['category']) && $_GET['category'] > 0){
    $whereClauses[] = "products.category_id = ?";
    $params[] = (int)$_GET['category'];
    
    // Récupérer le nom de la catégorie active
    $catStmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $catStmt->execute([(int)$_GET['category']]);
    $currentCategory = $catStmt->fetchColumn();
}

// Recherche par mot-clé
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $searchWord = trim($_GET['search']);
    $whereClauses[] = "products.name LIKE ?";
    $params[] = "%" . $searchWord . "%";
}

// Construire la clause WHERE dynamique
$where = "";
if (count($whereClauses) > 0) {
    $where = " WHERE " . implode(" AND ", $whereClauses);
}

// 3. Récupération des produits filtrés
$sql = "SELECT products.*, categories.name AS category
    FROM products
    JOIN categories ON products.category_id = categories.id" . $where;

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>

<div class="container mt-4">

    <!-- Section titre avec Filtre actif -->
    <div class="text-center mb-4">
        <h2 class="fs-3 text-secondary">
            Filtre actif : 
            <span class="text-primary fw-bold">
                <?php 
                if ($currentCategory && !empty($searchWord)) {
                    echo htmlspecialchars($currentCategory) . " + Recherche : \"" . htmlspecialchars($searchWord) . "\"";
                } elseif ($currentCategory) {
                    echo htmlspecialchars($currentCategory);
                } elseif (!empty($searchWord)) {
                    echo "Recherche : \"" . htmlspecialchars($searchWord) . "\"";
                } else {
                    echo "Toutes les catégories";
                }
                ?>
            </span>
        </h2>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="card shadow-sm p-3 mb-4 bg-light">
        <form method="GET" action="products.php" class="row g-2 align-items-center">
            
            <!-- Input Recherche par nom -->
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">🔍</span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0" 
                           placeholder="Rechercher un produit..." 
                           value="<?= htmlspecialchars($searchWord) ?>">
                </div>
            </div>

            <!-- Menu Déroulant "Toutes les catégories" -->
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">📁 Toutes les catégories</option>
                    <?php foreach($allCategories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= isset($_GET['category']) && $_GET['category'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Boutons d'actions -->
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Rechercher
                </button>
                <?php if(!empty($searchWord) || $currentCategory): ?>
                    <a href="products.php" class="btn btn-secondary" title="Réinitialiser">
                        🔄
                    </a>
                <?php endif; ?>
            </div>

        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🛍 Liste des Produits</h2>
        <a href="product_add.php" class="btn btn-success">
            ➕ Ajouter produit
        </a>
    </div>

    <div class="card shadow p-3">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td>
                        <?php if(!empty($p['image'])): ?>
                            <img src="../assets/images/<?= $p['image']; ?>"
                            width="60" height="60"
                            style="object-fit:cover;border-radius:8px;">
                        <?php else: ?>
                            <span>Aucune image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['name']); ?></td>
                    <td class="text-success fw-bold">
                        <?= number_format($p['price'], 2); ?> $
                    </td>
                    <td>
                        <?= htmlspecialchars($p['category']); ?>
                    </td>
                    <td>
                        <a href="product_edit.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm">
                            ✏ Modifier
                        </a>
                        <a href="product_delete.php?id=<?= $p['id']; ?>" onclick="return confirm('Supprimer ce produit ?')" class="btn btn-danger btn-sm">
                            🗑 Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../includes/footer.php"; ?>