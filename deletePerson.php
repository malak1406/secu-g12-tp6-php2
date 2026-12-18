<?php
// Démarrage de session pour modifier le même tableau de personnes.
// Concept $_SESSION : cours PHP, slides 119 à 128.
session_start();

// Les données de suppression sont envoyées avec POST.
// Superglobale $_SERVER et superglobale $_POST : cours PHP, slides 76 et 91.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idInput = trim($_POST['id'] ?? '');

// Validation serveur de l'identifiant : entiers strictement positifs,
// éventuellement séparés par des virgules.
$parts = array_filter(array_map('trim', explode(',', $idInput)), 'strlen');
$ids = [];
foreach ($parts as $part) {
    if (!ctype_digit($part) || (int)$part < 1) {
        http_response_code(400);
        echo '<p>Identifiant invalide. Utilisez un ou plusieurs numéros positifs.</p>';
        echo '<a href="index.php">Retour</a>';
        exit;
    }
    $ids[] = (int)$part;
}

if (empty($ids) || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// Les numéros affichés commencent à 1, alors que les indices du tableau commencent à 0.
// On retire les indices en ordre décroissant pour ne pas décaler les éléments restants.
$indexes = [];
foreach ($ids as $id) {
    $index = $id - 1;
    if (array_key_exists($index, $_SESSION['persons'])) {
        $indexes[] = $index;
    }
}
$indexes = array_unique($indexes);
rsort($indexes);

foreach ($indexes as $index) {
    array_splice($_SESSION['persons'], $index, 1);
}

// Retour à la page principale après suppression.
header('Location: index.php');
exit;
