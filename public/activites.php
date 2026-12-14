<?php
$titrePage = 'Catalogue';
$activites = require __DIR__ . '/../src/donnees/demo.php';
// Étape 1 : remplacer ce tableau de démonstration par les résultats d’une requête PDO.

require_once "bdd.php";
$sql = "SELECT id, titre, description FROM idee";
$requete = $pdo->query($sql);
$idees = $requete->fetchAll(PDO::FETCH_ASSOC)

require __DIR__ . '/../src/inclusions/entete.php';
?>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
