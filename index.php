<?php
require 'config.php';
require_once 'partials/header.php';
require_once 'partials/footer.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= NOM_SITE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2> <?= $titre ?></h2>
    <p>TVA appliquée : <?= TVA * 100 ?> %</p>
    <p>Auteur : <?= $auteur ?> - publié en <?= $annee ?> - <?= $prixHT ?> € HT</p>
    <p>Nous sommes le <?= date('d/m/Y') ?>.</p>
    <p>Page générée par PHP <?= PHP_VERSION ?></p>
    <p> <?= mb_strtoupper($titre); ?> </p>
    <p> <?= mb_strlen($titre); ?> </p>
    <p> <?= mb_substr($resume, 0, 40) . '...'; ?> </p>
    <p> <?= strlen($auteur), ' / ', mb_strlen($auteur); ?> </p>
    <p> <?= $age ?> </p>
    <p> <?= $prixRemise ?> </p>
    <p> <?= $nbAchetables ?> </p>
    <p> <?= number_format($prixTTC, 2, ',', ' ') . '€'; ?> </p>
    <p class="pied">&copy; <?= date('Y') ?> - <?= NOM_SITE ?></p>
</body>
</html>