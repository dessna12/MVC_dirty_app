<?php
echo "<h1>Liste des produits</h1>";
echo "<ul>";
foreach ($produits as $p) {
    // Logique métier + HTML mélangés 🤮
    if ($p['prix'] > 500) {
        echo "<li><b>{$p['nom']} - {$p['prix']} € (LUXE)</b></li>";
    } else {
        echo "<li><a href='?action=detail&id={$p['id']}'>{$p['nom']} - {$p['prix']} €</a></li>";
    }
}
echo "</ul>";
