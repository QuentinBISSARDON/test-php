<?php
$stock = 6;
if ($stock === 0) {
    $statut = 'Rupture de stock';
} elseif ($stock < 5) {
    $statut = "Plus que $stock exemplaires";
} else {
    $statut = 'En stock';
}
require 'config.php';
require_once 'partials/footer.php';
require_once 'partials/header.php';
require_once 'calculs.php';
require 'donnees.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= NOM_SITE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2> <?= NOM_SITE ?></h2>
    <p>Statut : <?= $statut ?> </p>
    <p>Page générée par PHP <?= PHP_VERSION ?></p>
    <p class="pied">&copy; <?= date('Y') ?> - <?= NOM_SITE ?></p>
</body>
</html>