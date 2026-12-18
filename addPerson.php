<?php
// La session permet de retrouver et modifier le tableau partagé entre les pages.
// Concept $_SESSION : cours PHP, slides 119 à 128.
session_start();

// Vérification de la méthode et récupération des champs du formulaire.
// Superglobale $_SERVER et superglobale $_POST : cours PHP, slides 76 et 91.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$pointsInput = $_POST['points'] ?? '';

// Validation côté serveur : les champs texte ne doivent pas être vides,
// et les points doivent être un entier positif ou nul.
// Les filtres et la validation PHP sont présentés dans la partie « Pour aller plus loin », slide 133.
if ($nom === '' || $prenom === '' || $pointsInput === '' ||
    !filter_var($pointsInput, FILTER_VALIDATE_INT) && $pointsInput !== '0' ||
    (int)$pointsInput < 0 || strlen($nom) > 60 || strlen($prenom) > 60) {
    http_response_code(400);
    echo '<p>Données invalides. Vérifiez le nom, le prénom et les points.</p>';
    echo '<a href="formAdd.php">Retour au formulaire</a>';
    exit;
}

// Initialisation de la liste si la session n'en contient pas encore.
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [];
}

// Ajout d'un tableau associatif avec les clés imposées : nom, prenom, points.
// Tableau associatif : cours PHP, slide 64.
$_SESSION['persons'][] = [
    'nom' => $nom,
    'prenom' => $prenom,
    'points' => (int)$pointsInput
];

// Redirection après traitement pour revenir à la liste.
header('Location: index.php');
exit;
