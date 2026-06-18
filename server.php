<?php
// Connexion à la base de données
$serveur = "localhost";
$utilisateur = "absolvierteraufträge";
$motDePasse = "votre_mot_de_passe";
$baseDeDonnees = "absolvierter aufträge";

$connexion = new mysqli($serveur, $utilisateur, $motDePasse, $baseDeDonnees);

// Vérifier la connexion
if ($connexion->connect_error) {
    die("Échec de la connexion : " . $connexion->connect_error);
}

// Requête pour récupérer les données
$sql = "SELECT Auftrag_ID, Auftragname, Abgeschlossene_Stunden, Datum FROM votre_table";
$resultat = $connexion->query($sql);
if ($resultat->num_rows > 0) {
    while ($row = $resultat->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["Auftrag_ID"] . "</td>";
        echo "<td>" . $row["Auftragname"] . "</td>";
        echo "<td>" . $row["Abgeschlossene_Stunden"] . "</td>";
        echo "<td>" . $row["Datum"] . "</td>";
        echo "</tr>";
    }
} else {
    echo "Aucune donnée trouvée.";
}
$connexion->close();

?>
