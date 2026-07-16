<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int) $_GET['id'];

$conn->beginTransaction();

try {
    $stmt = $conn->prepare("DELETE FROM cart WHERE product_id = ?");
    $stmt->execute([$id]);

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    $conn->commit();
    header("Location: products.php");
    exit();
} catch (PDOException $e) {
    $conn->rollBack();
    die("Erreur lors de la suppression du produit : " . $e->getMessage());
}
?>