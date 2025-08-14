# TP PHP - "MVC" pas très MVC 💀

Ce projet est une application PHP de gestion de produits.  
Elle **semble** utiliser le modèle MVC, mais pas totalement…  
À vous de découvrir ce qui ne va pas et de l'améliorer !

---

## 🎯 Objectifs

1. **Faire tourner l'application telle qu'elle est fournie.**
2. Comprendre comment elle fonctionne.
3. Identifier les problèmes d'architecture et de sécurité.
4. Refactoriser le code pour respecter un vrai modèle MVC.

## 🚀 Lancer le projet

1. Crée la base et les données :
```bash
mysql -u root -p < database/init.sql
```

2. Lance un serveur PHP :
```bash
php -S localhost:8000
```

3. Ouvre dans le navigateur : 
```
http://localhost:8000
```

## 📌 Étapes du TP

### Phase 1 - Analyse

- Repérez où sont situées les requêtes SQL.

- Repérez où se trouve la logique métier.

- Comprenez comment la vue reçoit les données.

### Phase 2 - Refactorisation

- Déplacer les accès à la base de données dans la couche Modèle.

- Supprimer la logique métier des vues.

- Séparer proprement :

    - Modèle (données + accès BDD)

    - Contrôleur (logique de traitement)

    - Vue (affichage pur)


## 💡 À propos de PDO

PDO (PHP Data Objects) est une extension PHP qui permet d'accéder à différentes bases de données (MySQL, PostgreSQL, SQLite, etc.) via une interface unifiée.

### Connexion avec PDO
```php
$pdo = new PDO("mysql:host=localhost;dbname=ma_base;charset=utf8", "utilisateur", "motdepasse");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

```
### Requête simple  

```php
$stmt = $pdo->query("SELECT * FROM produits");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

```
### Requête préparée

```php
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

```

PDO est recommandé car :

- Il est compatible avec plusieurs SGBD.

- Il gère les requêtes préparées (protège contre les injections SQL).

- Il propose une API simple et flexible.

## ✨ Challenge bonus

- Sécuriser toutes les requêtes avec des requêtes préparées.

- Ajouter une fonctionnalité de recherche de produit par nom.

- Ajouter un formulaire pour créer un produit.

