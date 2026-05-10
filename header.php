<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Website</title>
    <script src="Script.js" defer></script>
    <link rel="stylesheet" href="/PHP-projet/index.css">
    <link rel="stylesheet" href="bootstrap_min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="div1">
      <h1 id="title">Products Selling App</h1>
      <div class="div2">
          <?php
        // Pour pourvoir récupère le nom du fichier actuel dans lequel on est(ex: index.php)
            $current_uri = $_SERVER['REQUEST_URI'];
        ?>
        <a href="/PHP-projet/Accueil.php"  > Accuiel </a>
        <a href="/PHP-projet/index.php"  > Produits </a>
        <a href="/PHP-projet/Category\Category.php"  > Catégories </a>
      </div>
    </div>
    <div class="container">
       