<?php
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
    <p><?= $info1 ?></p>
    <p><?= $info2 ?></p>
    <p><?= $info3 ?></p>
    <p>TVA appliquée : <?= TVA * 100 ?> %</p>
    <p>Page générée par PHP <?= PHP_VERSION ?></p>
    <p class="pied">&copy; <?= date('Y') ?> - <?= NOM_SITE ?></p>
</body>
</html>