<?php
// Démarrage de session pour conserver les données entre les pages.
// Variable superglobale $_SESSION : cours PHP, slides 119 à 128.
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-container">
    <h1>Ajouter une personne</h1>
    <form action="addPerson.php" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required maxlength="60">

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required maxlength="60">

        <label for="points">Points :</label>
        <input type="number" id="points" name="points" min="0" step="1" required>

        <div class="form-actions">
            <button class="btn success" type="submit">Ajouter</button>
            <a class="btn secondary" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
