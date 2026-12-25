
<?php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$titre = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $formateur = trim($_POST['formateur'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $duree = trim($_POST['duree'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? '');
    $places = trim($_POST['places'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $statut = trim($_POST['statut'] ?? '');
    if (
        empty($titre) ||
        empty($description) ||
        empty($categorie) ||
        empty($formateur) ||
        empty($niveau) ||
        empty($duree) ||
        empty($date_debut) ||
        $places === '' ||
        empty($statut)
    ) {
        die("Veuillez remplir tous les champs.");
    }

    if (!is_numeric($duree) || $duree <= 0) {
    die("La durée doit être un nombre supérieur à 0.");
}
    $sql = "INSERT INTO formations
    (nom_de_formation, description, categorie, nom_de_formateur,
    niveau, duree_en_heures, Date_de_debut, nombre_de_places, image, Statut)
    VALUES
    (:titre, :description, :categorie, :formateur,
    :niveau, :duree, :date_debut, :places, :image, :statut)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':categorie' => $categorie,
        ':formateur' => $formateur,
        ':niveau' => $niveau,
        ':duree' => $duree,
        ':date_debut' => $date_debut,
        ':places' => $places,
        ':image' => $image,
        ':statut' => $statut
    ]);

    header("Location: index.php?message=Formation ajoutée avec succès");
    exit;
}
