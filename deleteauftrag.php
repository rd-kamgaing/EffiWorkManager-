<?php
        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator' || $position === 'Projektmanager') {
                // Der Benutzer ist Chef und darf die Seite sehen
                echo '';
            } else {
                // Der Benutzer hat keine Berechtigung für diese Seite
                header("Location: index.php");
            }
        } else {
            // Der Benutzer ist nicht angemeldet
            header("Location: index.php");
        }
    ?>

<?php
include("connection.php");

if (isset($_GET["AuftragID"])) {
    $id = mysqli_real_escape_string($link, $_GET["AuftragID"]);

    // Vor dem Löschen aus der 'auftrag'-Tabelle, Einträge in 'auftrag_mitarbeiter' löschen
    mysqli_query($link, "DELETE FROM auftrag_mitarbeiter WHERE AuftragID = $id");

    // Dann den Eintrag aus der 'auftrag'-Tabelle löschen
    mysqli_query($link, "DELETE FROM auftrag WHERE AuftragID = $id");

    // Nach dem Löschen zum Auftrags-Dashboard weiterleiten
    header("Location: auftrag.php");
    exit();
}
?>
