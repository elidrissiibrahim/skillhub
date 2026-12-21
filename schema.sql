CREATE DATABASE IF NOT EXISTS skillhub;
USE skillhub;

CREATE TABLE formations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_de_formation VARCHAR(100) NOT NULL,
    description TEXT ,
    categorie VARCHAR(50) NOT NULL,
    nom_de_formateur VARCHAR(50) NOT NULL,
    niveau ENUM(
        'Débutant',
        'Intermédiaire',
        'Avancé'
    )NOT NULL,
    duree_en_heures INT NOT NULL CHECK(duree_en_heures > 0),
    prix_en_DH DECIMAL(10,2) NOT NULL CHECK(prix_en_DH > 0),
    Date_de_debut DATE NOT NULL,
    nombre_de_places INT NOT NULL CHECK(nombre_de_places > 0),
    image VARCHAR(255) NOT NULL,
    Statut ENUM(
        'Disponible',
        'Complet',
        'Annulé'
    ) NOT NULL DEFAULT 'Disponible',
    date_de_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);