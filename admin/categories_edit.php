<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: categories.php");
    exit();
}

$id = (int)$_GET['id'];

// get category
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$category){
    header("Location: categories.php");
    exit();
}

$msg = null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    if($name === ''){
        $msg = 'Le nom ne peut pas être vide.';
    } elseif(strlen($name) > 100){
        $msg = 'Le nom est trop long (max 100 caractères).';
    } else {
        // vérifier unicité (autre que l'actuelle)
        $uniq = $conn->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?");
        $uniq->execute([$name, $id]);
        if($uniq->fetchColumn() > 0){
            $msg = 'Une catégorie avec ce nom existe déjà.';
        } else {
            $update = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
            if($update->execute([$name, $id])){
                // redirect back to categories list with success flag
                header("Location: categories.php?updated=1");
                exit();
            } else {
                $msg = 'Erreur lors de la mise à jour.';
            }
        }
    }
}

?>

<?php include "../includes/header.php"; ?>

<div class="container mt-4">

<h2>Modifier catégorie</h2>

<?php if($msg): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>">
    </div>
    <button class="btn btn-primary">Enregistrer</button>
    <a href="categories.php" class="btn btn-secondary">Annuler</a>
</form>

</div>

<?php include "../includes/footer.php"; ?>