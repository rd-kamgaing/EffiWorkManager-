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
$sql = "SELECT * FROM kosten";
$result = $conn->query($sql);

$gesamtkosten = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Hier die Berechnung der Gesamtkosten
        $gesamtkosten += $row['Gesamtkosten']; 
    }
} else {
    echo "Keine Kosten gefunden.";
}

$conn->close();
?>
