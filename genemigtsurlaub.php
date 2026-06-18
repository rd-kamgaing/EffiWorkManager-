<?php
        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator'  || $position === 'Projektmanager') {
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
// Datenbankverbindung herstellen
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Überprüfen Sie, ob die URL-Parameter vorhanden sind
if (isset($_GET['urlaubid'])) {
    $urlaubid = $_GET['urlaubid'];

    // Aktualisieren Sie den Status auf "Genehmigt"
    $sql = "UPDATE urlaub SET status='Genehmigt' WHERE id=$urlaubid";

    if ($conn->query($sql) === TRUE) {
        echo "Status erfolgreich aktualisiert.";
    } else {
        echo "Fehler beim Aktualisieren des Status: " . $conn->error;
    }

    // Verbindung schließen
    $conn->close();

    // Zurück zur Hauptseite weiterleiten
    header("Location: urlaubsgehnemigung.php");
    exit();
} else {
    echo "Ungültige Anforderung.";
}
?>
