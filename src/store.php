<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['title'] ?? '');
    // TODO : récupérer les autres champs.
    // TODO : vérifier les données et signaler les erreurs.
    // TODO : arrêter le traitement si une donnée est invalide.

    // TODO : écrire l'INSERT dans $sql (paramètres nommés).
    $stmt = $pdo->prepare($sql);
    // TODO : exécuter avec les valeurs validées.
    // TODO : rediriger après succès avec header() et exit.
}
