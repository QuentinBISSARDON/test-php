<?php
const NOM_SITE = 'Ma bibliothèque';
const TVA = 0.055;
$ligne1 = $titre . ' - ' . $auteur . ' ( ' . $annee . ' ( ';
$ligne2 = "$titre - $auteur (annee)";
$resume = "Un pilote échoué dans le désert rencontre un jeune prince.";
$titre = "Le <i>Petit</i> prince";
$auteur = 'Antoine de Saint-éxupery';
$annee = 1943;
$prixHT = 7.9;
$prixTTC = $prixHT * (1 + TVA);
$disponible = true;
$age = (int) date('Y') - $annee;
$prixRemise = round($prixTTC * 0.9, 2);
$nbAchetables = (int) floor(40 / $prixTTC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= NOM_SITE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1> <?= NOM_SITE ?></h1>
    <h2> <?= $titre ?></h2>
    <h2> <?= htmlspecialchars($titre) ?> </h2>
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
</body>
</html>