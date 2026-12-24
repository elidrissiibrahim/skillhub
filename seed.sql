SET NAMES utf8mb4;
USE skillhub;

INSERT INTO formations
(nom_de_formation, description, categorie, nom_de_formateur, niveau, duree_en_heures, prix_en_DH, Date_de_debut, nombre_de_places, image, Statut)
VALUES
('HTML & CSS', 'Créer des pages web responsives', 'Développement Web', 'Sara Benali', 'Débutant', 40, 1500.00, '2027-01-11', 20, 'images/html-css.jpg', 'Disponible'),
('JavaScript Moderne', 'ES6+, DOM et API Fetch', 'Développement Web', 'Youssef Amrani', 'Intermédiaire', 60, 2500.00, '2027-01-18', 18, 'images/javascript.jpg', 'Disponible'),
('React', 'Composants, hooks et routage', 'Développement Web', 'Youssef Amrani', 'Avancé', 70, 3500.00, '2027-02-08', 15, 'images/react.jpg', 'Disponible'),
('Node.js et Express', 'Construire une API REST', 'Développement Web', 'Karim Tazi', 'Intermédiaire', 50, 3000.00, '2027-02-15', 16, 'images/nodejs.jpg', 'Complet'),
('MySQL', 'Modélisation et requêtes SQL', 'Base de données', 'Nadia El Fassi', 'Débutant', 35, 1800.00, '2027-01-25', 25, 'images/mysql.jpg', 'Disponible'),
('Python pour la Data', 'Analyse de données avec Pandas', 'Data', 'Omar Chraibi', 'Intermédiaire', 55, 3200.00, '2027-03-01', 20, 'images/python.jpg', 'Disponible'),
('UI/UX Design avec Figma', 'Maquettes et prototypes', 'Design', 'Salma Idrissi', 'Débutant', 30, 2000.00, '2027-03-08', 15, 'images/figma.jpg', 'Disponible'),
('Cybersécurité', 'Principes de protection des systèmes', 'Réseaux et Sécurité', 'Mehdi Alaoui', 'Avancé', 80, 4500.00, '2027-03-15', 12, 'images/cybersecurite.jpg', 'Annulé'),
('Git et GitHub', 'Gestion de versions et travail en équipe', 'Outils', 'Karim Tazi', 'Débutant', 15, 800.00, '2027-01-06', 30, 'images/git.jpg', 'Disponible'),
('Marketing Digital', NULL, 'Marketing', 'Imane Berrada', 'Débutant', 25, 1200.00, '2027-04-05', 22, 'images/marketing.jpg', 'Disponible');
