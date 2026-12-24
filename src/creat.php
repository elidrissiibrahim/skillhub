<?php
require_once "db.php";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub - Ajouter une formation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-600 text-white p-5 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">SkillHub</h1>

            <a href="index.php" class="bg-white text-blue-600 px-5 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                ACCUEIL
            </a>
        </div>
    </header>

    <main class="container mx-auto p-5">

        <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-md">

            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                Ajouter une formation
            </h2>

            <p class="text-gray-500 mb-6">
                Remplissez les informations de la nouvelle formation.
            </p>

            <form class="grid grid-cols-1 md:grid-cols-2 gap-5"
                action="store.php" method="POST">

                <div>
                    <label for="title" class="block font-medium text-gray-700 mb-2">Intitulé</label>
                    <input type="text" id="title" name="title"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="description" class="block font-medium text-gray-700 mb-2">Description</label>
                    <input type="text" id="description" name="description"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="categorie" class="block font-medium text-gray-700 mb-2">Catégorie</label>
                    <input type="text" id="categorie" name="categorie"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="formateur" class="block font-medium text-gray-700 mb-2">Formateur</label>
                    <input type="text" id="formateur" name="formateur"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                <label for="niveau" class="block font-medium text-gray-700 mb-2">niveau</label>
                    <select id="niveau" name="niveau"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Debutant">Debutant</option>
                        <option value="Intermediaire">Intermediaire</option>
                        <option value="Avance">Avance</option>
                    </select>
                </div>
                <div>
                    <label for="duree" class="block font-medium text-gray-700 mb-2">Durée</label>
                    <input type="text" id="duree" name="duree"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="date_debut" class="block font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="date" id="date_debut" name="date_debut"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="places" class="block font-medium text-gray-700 mb-2">Nombre de places</label>
                    <input type="number" id="places" name="places"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="image" class="block font-medium text-gray-700 mb-2">Image</label>
                    <input type="text" id="image" name="image"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="statut" class="block font-medium text-gray-700 mb-2">Statut</label>
                    <select id="statut" name="statut"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annule">Annule</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex justify-end gap-3 mt-4">

                    <a href="index.php"
                        class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                        Annuler
                    </a>

                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        + Ajouter la formation
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>