<?php
//slide 125 : sessions
session_start();

if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}

$persons = $_SESSION['persons'];
$lignes = count($persons);
$points = 0;

foreach ($persons as $person) {
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table>
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                </tr>
            </thead>
            <tbody id="tbody_persons">
                <?php
                foreach ($persons as $index => $person) {
                    echo '<tr class="row">';
                    echo '<td class="col_number">' . ($index + 1) . '</td>';
                    echo '<td class="col_text">' . htmlspecialchars($person['nom']) . '</td>';
                    echo '<td class="col_text">' . htmlspecialchars($person['prenom']) . '</td>';
                    echo '<td class="col_number">' . $person['points'] . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <div id="container_btn">
            <a href="dataJson.php" class="btn-consol">Console Tableau</a>
            <a href="formDelete.php" class="btn-del">Supprimer</a>
            <a href="formAdd.php" class="btn-add">Ajouter</a>
        </div>
    </div>
</body>
</html>