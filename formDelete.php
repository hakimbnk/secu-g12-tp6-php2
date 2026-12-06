<?php
// slide XX : sessions
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Supprimer une personne</h2>
        <form method="post" action="deletePerson.php">
            <div class="form_group">
                <label for="id">ID:</label>
                <input type="number" id="id" name="id" min="1" required>
            </div>
            <div class="form_buttons">
                <button type="submit" class="btn-blue">Supprimer</button>
                <button type="submit" class="btn-blue" formaction="index.php" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>