<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Ajouter une personne</h2>
        <form  action="addPerson.php" method="post">
            <div class="form_group">
                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            <div class="form_group">
                <label for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>
            <div class="form_group">
                <label for="points">Points:</label>
                <input type="number" id="points" name="points" min="0" required>
            </div>
            <div class="form_buttons">
                <button type="submit" class="btn-blue">Ajouter</button>
                <button type="submit" class="btn-blue" formaction="index.php" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>