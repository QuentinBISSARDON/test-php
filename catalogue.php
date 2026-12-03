<?php
include 'config.php';
include_once 'calculs.php';
include_once 'partials/header.php';

$livres = require 'donnees.php';

$nbExemplaires = 0;
$valeurTotale = 0;
$sommeHT = 0;

foreach ($livres as $livre) {
    $nbExemplaires += $livre['stock'];
    $valeurTotale += $livre['prixHT'] * (1 + TVA) * $livre['stock'];
    $sommeHT += $livre['prixHT'];
}

$prixMoyenHT = $sommeHT / count($livres);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue</title>
</head>
<body>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Prix HT</th>
                <th>Prix TTC</th>
                <th>Stock</th>
                <th>Valeur du stock (TTC)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livres as $livre): ?>
                <?php
                $prixTTC = $livre['prixHT'] * (1 + TVA);
                $valeur = $prixTTC * $livre['stock'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($livre['titre']) ?></td>
                    <td><?= number_format($livre['prixHT'], 2, ',', ' ') ?> €</td>
                    <td><?= number_format($prixTTC, 2, ',', ' ') ?> €</td>
                    <td><?= $livre['stock'] ?></td>
                    <td><?= number_format($valeur, 2, ',', ' ') ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th><?= $nbExemplaires ?></th>
                <th><?= number_format($valeurTotale, 2, ',', ' ') ?> €</th>
            </tr>
        </tfoot>
    </table>

    <p>Prix moyen HT : <?= number_format($prixMoyenHT, 2, ',', ' ') ?> €</p>
    <p>TVA appliquée : <?= TVA * 100 ?> %</p>
</body>
</html>