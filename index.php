<?php
const NOM_SITE = 'Ma bibliothèque';
const TVA = 0.055;
$titre = 'Le petit prince';
$auteur = 'Antoine de Saint-exupery';
$annee = 1943;
$prixHT = 7.9;
$disponible = true;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= NOM_SITE ?></title>
</head>
<body>
    <h1><?= NOM_SITE ?></h1>
    <h2><?= $titre ?></h2>
    <p>TVA appliquée : <?= TVA * 100 ?> %</p>
    <p>Auteur : <?= $auteur ?> - publié en <?= $annee ?> - <?= $prixHT ?> € HT</p>
    <p>Nous sommes le <?= date('d/m/Y') ?>.</p>
    <p>Page générée par PHP <?= PHP_VERSION ?></p>
</body>
</html>