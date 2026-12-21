<?php
$dsn = "mysql:host=mysql;dbname=skillhub;port=3306";
$username= "root";
$password="root";


try {
    $pdo = new PDO($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie";
} catch (PDOException $err){
    echo "Erreur : " . $err->getMessage();
}

// try {
//     $pdo = new PDO($dsn,$username,$password, [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
//     ]);
//     echo "Connexion réussie";
// } catch (PDOException $err){
//     echo "Erreur : " . $err->getMessage();n
// }
?>