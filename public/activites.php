<?php
$titrePage = 'Catalogue';
$activites = require __DIR__ . '/../src/donnees/demo.php';
// Étape 1 : remplacer ce tableau de démonstration par les résultats d’une requête PDO.
require_once "bdd.php";
$sql = SELECT id, titre, description FROM idee date_activite, lieu, capacite
        FROM activite
      WHERE date_activite >= NOW();
ORDER BY date_activite ASC";
$requete = $pdo->query($sql);
$idees = $requete->fetchAll(PDO::FETCH_ASSOC);
 if count($idees) === 0 {
 echo "Votre liste est vide";
require __DIR__ . '/../src/inclusions/entete.php';
<?php require __DIR__ . '/../src/inclusions/pied.php';
 else {
    foreach ($activites as $activite) {
        echo "<div class='card mb-3'><div class='card-body'>";
        echo "<h2 class='h5'>" . htmlspecialchars($activite["titre"], ENT_QUOTES, "UTF-8") . "</h2>";
        echo "<p>" . htmlspecialchars($activite["date_activite"], ENT_QUOTES, "UTF-8")
           . " – " . htmlspecialchars($activite["lieu"], ENT_QUOTES, "UTF-8") . "</p>";
        echo "<a class='btn btn-primary' href='activite.php?id=" . (int) $activite["id"] . "'>Voir la fiche</a>";
        echo "</div></div>";
    }
}
?>
