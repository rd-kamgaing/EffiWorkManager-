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

    // Aktualisieren Sie den Status auf "Abgelehnt"
    $sql = "UPDATE urlaub SET status='Abgelehnt' WHERE id=$urlaubid";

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
