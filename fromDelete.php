<?php
// La session est démarrée pour accéder à la liste des personnes.
// Concept $_SESSION : cours PHP, slides 119 à 128.
session_start();

// Récupération des numéros cochés depuis le formulaire de la page index.
// La superglobale $_GET permet de lire les données envoyées dans l'URL : cours PHP, slides 82-84.
$selected = $_GET['selected'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-container">
    <h1>Supprimer une personne</h1>
    <form action="deletePerson.php" method="post">
        <label for="id">ID :</label>
        <input type="text" id="id" name="id"
               value="<?= htmlspecialchars(implode(',', array_map('strval', (array)$selected)), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Numéro de ligne (ex. 2 ou 1,3)" required>
        <p class="hint">Saisissez un numéro de ligne. Plusieurs numéros peuvent être séparés par une virgule.</p>
        <div class="form-actions">
            <button class="btn danger" type="submit">Supprimer</button>
            <a class="btn secondary" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
