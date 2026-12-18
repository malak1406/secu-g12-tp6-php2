<?php
session_start();

// Slide 64 : Les tableaux associatifs
// Déclaration du tableau des personnes
if (!isset($_SESSION['persons'])) {
    $persons = array(
        1 => array(
            "nom" => "nom1",
            "prenom" => "prenom1",
            "points" => 5
        ),
        2 => array(
            "nom" => "nom2",
            "prenom" => "prenom2",
            "points" => 10
        ),
        3 => array(
            "nom" => "nom3",
            "prenom" => "prenom3",
            "points" => 15
        )
    );

    $_SESSION['persons'] = $persons;
}

// Récupération du tableau depuis la session
$persons = $_SESSION['persons'];

// Slide 70 : La boucle foreach
// Calcul du nombre de lignes et du total des points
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des personnes</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Liste des personnes</h2>

        <form action="fromDelete.php" method="GET">

            <table>

                <thead>
                    <tr>
                        <th class="col_number">N°</th>
                        <th class="col_text">Nom</th>
                        <th class="col_text">Prénom</th>
                        <th class="col_number">Points</th>
                        <th class="col_chkbox">Sélection</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    // Slide 69 : Parcours du tableau avec foreach
                    // Le numéro est calculé dynamiquement
                    $numero = 1;

                    foreach ($persons as $id => $person) {
                    ?>

                        <tr class="row">

                            <td class="col_number">
                                <?php echo $numero; ?>
                            </td>

                            <td class="col_text">
                                <?php echo htmlspecialchars($person['nom']); ?>
                            </td>

                            <td class="col_text">
                                <?php echo htmlspecialchars($person['prenom']); ?>
                            </td>

                            <td class="col_number">
                                <?php echo $person['points']; ?>
                            </td>

                            <td class="col_chkbox">
                                <input
                                    type="checkbox"
                                    name="ids[]"
                                    value="<?php echo $id; ?>">
                            </td>

                        </tr>

                    <?php
                        $numero++;
                    }
                    ?>

                </tbody>

            </table>

            <!-- Résumé du tableau -->
            <div class="summary">

                <p id="p1">
                    <?php echo $lignes; ?> ligne(s)
                </p>

                <p id="p3">
                    Total points : <?php echo $points; ?>
                </p>

            </div>

            <!-- Boutons d'action -->
            <div class="actions">

                <a href="dataJson.php" class="btn console">
                    Console Tableau
                </a>

                <button type="submit" class="btn delete">
                    Supprimer
                </button>

                <a href="fromAdd.php" class="btn add">
                    Ajouter
                </a>

            </div>

        </form>

    </div>

</body>
</html>