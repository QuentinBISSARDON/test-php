<?php
include 'config.php';
include_once 'donnees.php';
include_once 'calculs.php';
include_once 'partials/header.php';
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
            <tr>
                <td><?= $titre1 ?></td>
                <td><?= number_format($prixHT1, 2, ',', ' ') ?> €</td>
                <td><?= number_format($prixTTC1, 2, ',', ' ') ?> €</td>
                <td><?= $stock1 ?></td>
                <td><?= number_format($valeur1, 2, ',', ' ') ?> €</td>
            </tr>
            <tr>
                <td><?= $titre2 ?></td>
                <td><?= number_format($prixHT2, 2, ',', ' ') ?> €</td>
                <td><?= number_format($prixTTC2, 2, ',', ' ') ?> €</td>
                <td><?= $stock2 ?></td>
                <td><?= number_format($valeur2, 2, ',', ' ') ?> €</td>
            </tr>
            <tr>
                <td><?= $titre3 ?></td>
                <td><?= number_format($prixHT3, 2, ',', ' ') ?> €</td>
                <td><?= number_format($prixTTC3, 2, ',', ' ') ?> €</td>
                <td><?= $stock3 ?></td>
                <td><?= number_format($valeur3, 2, ',', ' ') ?> €</td>
            </tr>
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