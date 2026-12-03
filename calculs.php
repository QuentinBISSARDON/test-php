<?php
include 'config.php';
include_once 'donnees.php';

$prixTTC1 = $prixHT1 * (1 + TVA);
$prixTTC2 = $prixHT2 * (1 + TVA);
$prixTTC3 = $prixHT3 * (1 + TVA);

$valeur1 = $prixTTC1 * $stock1;
$valeur2 = $prixTTC2 * $stock2;
$valeur3 = $prixTTC3 * $stock3;

$valeurTotale = number_format(((float)$valeur1 + $valeur2 + $valeur3), 2, '.', '');
$nbExemplaires = $stock1 + $stock2 + $stock3;
$prixMoyenHT = number_format((((float)$prixHT1 + $prixHT2 + $prixHT3) / 3), 2, '.', '');
?>