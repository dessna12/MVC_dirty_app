<?php
require_once __DIR__ . '/../models/connexion.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    // SQL dans le controller 🤢
    $stmt = $pdo->query("SELECT * FROM produits");
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    require __DIR__ . '/../views/list.php';
} elseif ($action === 'detail') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->query("SELECT * FROM produits WHERE id = $id"); // Injection possible 😱
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);
    require __DIR__ . '/../views/detail.php';
} else {
    echo "Action non reconnue";
}
