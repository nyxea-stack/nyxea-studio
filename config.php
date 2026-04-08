<?php
$user = 'root';
$pass = 'nyxea_pass'; // ou 'root' ou rien
// Data Source Name
$dsn = 'mysql:host=db;port=3306;dbname=nyxea_db;charset=utf8';
try { //tentative de connexion :  création d’un objet de la classe PDO
$dbh= new PDO($dsn, $user, $pass);
// S'il y a des erreurs de connexion, un objet PDOException est lancé.
}
catch (PDOException $e) { // Gestion des erreurs
print "Erreur ! :".$e->getMessage()."<br/>";
die();
}
?>