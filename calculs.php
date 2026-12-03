<?php
include 'config.php';
include_once 'donnees.php';

$prixTTC1 = $prixHT1 * (1 + TVA);
$prixTTC2 = $prixHT2 * (1 + TVA);
$prixTTC3 = $prixHT3 * (1 + TVA);

$valeur1 = $prixTTC1 * $stock1;
$valeur2 = $prixTTC2 * $stock2;
$valeur3 = $prixTTC3 * $stock3;

$valeurTotale = $valeur1 + $valeur2 + $valeur3;
$nbExemplaires = $stock1 + $stock2 + $stock3;
$prixMoyenHT = ($prixHT1 + $prixHT2 + $prixHT3) / 3;
?>