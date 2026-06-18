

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

// Benutzerdaten aus der Datenbank abrufen
$sql = "SELECT * FROM auftrag";
$result = $conn->query($sql);

$abgeschlosseneAufträge = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Hier die Berechnung der Gesamtkosten
        if ($row['Auftragsstatus'] == "abgeschlossen") {
            $abgeschlosseneAufträge++;
        }
    }
} else {
    echo "Keine abgeschlossene Aufträge gefunden.";
}

$conn->close();
?>