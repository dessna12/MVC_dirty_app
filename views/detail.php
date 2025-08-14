<?php
if ($produit) {
    echo "<h1>Détail produit</h1>";
    echo "<p>Nom : {$produit['nom']}</p>";
    echo "<p>Prix : {$produit['prix']} €</p>";
    echo "<a href='?action=list'>Retour à la liste</a>";
} else {
    echo "Produit introuvable";
}
