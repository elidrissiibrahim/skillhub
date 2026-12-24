<?php
require_once "db.php";

$sql = "SELECT * FROM formations";
$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub - Catalogue</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <header class="bg-blue-600 text-white p-5">
        <div class="container mx-auto flex justify-between">
            <h1 class="text-2xl font-bold">SkillHub</h1>
            <a href="creat.php" class="bg-white text-blue-600 px-4 py-2 rounded">
                + Ajouter
            </a>
        </div>
    </header>

    <main class="container mx-auto p-5">

        <h2 class="text-2xl font-bold mb-4">Catalogue des formations</h2>

        <p class="mb-5">
            <?= count($formations) ?> formation(s) enregistrée(s)
        </p>
        <?php if (isset($_GET['message'])): ?>
            <p class="bg-green-100 text-green-700 p-3 mb-5 rounded">
                <?= htmlspecialchars($_GET['message']) ?>
            </p>
        <?php endif; ?>

        <?php if (empty($formations)): ?>

            <p class="bg-white p-5 rounded">
                Aucune formation enregistrée.
            </p>

        <?php else: ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                <?php foreach ($formations as $f): ?>

                    <div class="bg-white p-4 rounded-lg shadow">

                        <img src="<?= htmlspecialchars($f['image']) ?>"
                             class="w-full h-40 object-cover rounded">

                        <h3 class="text-xl font-bold mt-3">
                            <?= htmlspecialchars($f['nom_de_formation']) ?>
                        </h3>

                        <p class="text-blue-600">
                            <?= htmlspecialchars($f['categorie']) ?>
                        </p>

                        <p class="text-gray-600 mt-2">
                            <?= htmlspecialchars($f['description']) ?>
                        </p>

                        <p class="mt-3">
                            Formateur : <?= htmlspecialchars($f['nom_de_formateur']) ?>
                        </p>

                        <p>
                            Niveau : <?= htmlspecialchars($f['niveau']) ?>
                        </p>

                        <p>
                            Durée : <?= (int)$f['duree_en_heures'] ?> heures
                        </p>

                        <p>
                            Prix : <?= htmlspecialchars($f['prix_en_DH']) ?> DH
                        </p>

                        <p>
                            Date : <?= htmlspecialchars($f['Date_de_debut']) ?>
                        </p>

                        <p>
                            Places : <?= (int)$f['nombre_de_places'] ?>
                        </p>

                        <p>
                            Statut : <?= htmlspecialchars($f['Statut']) ?>
                        </p>

                        <div class="flex gap-2 mt-4">

                            <a href="details.php?id=<?= (int)$f['id'] ?>"
                               class="bg-gray-200 px-3 py-2 rounded">
                                Détails
                            </a>

                            <a href="modifier.php?id=<?= (int)$f['id'] ?>"
                               class="bg-blue-100 text-blue-700 px-3 py-2 rounded">
                                Modifier
                            </a>

                            <form action="supprimer.php" method="POST"
                                  onsubmit="return confirm('Supprimer cette formation ?')">

                                <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

                                <button type="submit"
                                        class="bg-red-100 text-red-700 px-3 py-2 rounded">
                                    Supprimer
                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <footer class="text-center p-5 text-gray-500">
        © 2026 SkillHub - Tous droits réservés.
    </footer>

</body>
</html>