<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verknüpfung überprüfen</title>
</head>
<body>

<h1>Aufträge und Mitarbeiter</h1>

<?php
// Verbindung zur Datenbank herstellen
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

// Überprüfen, ob die Verbindung erfolgreich hergestellt wurde
if ($conn->connect_error) {
    die("Verbindung fehlgeschlagen: " . $conn->connect_error);
}

// SQL-Abfrage für den JOIN von auftrag und mitarbeiter
$sql = "SELECT auftrag.AuftragID, auftrag.Auftragsstatus, auftrag.Beschreibung, auftrag.Zeitaufwand, mitarbeiter.Benutzername
        FROM auftrag
        JOIN mitarbeiter ON auftrag.MitarbeiterID = mitarbeiter.MitarbeiterID";

$result = $conn->query($sql);

// Überprüfen, ob Daten abgerufen werden können
if ($result->num_rows > 0) {
    // Tabellenkopf
    echo "<table border='1'>
            <tr>
                <th>AuftragID</th>
                <th>Auftragsstatus</th>
                <th>Beschreibung</th>
                <th>Zeitaufwand</th>
                <th>Mitarbeiter</th>
            </tr>";

    // Daten ausgeben
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['AuftragID']}</td>
                <td>{$row['Auftragsstatus']}</td>
                <td>{$row['Beschreibung']}</td>
                <td>{$row['Zeitaufwand']}</td>
                <td>{$row['Benutzername']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "Keine Daten gefunden";
}

// Verbindung zur Datenbank schließen
$conn->close();
?>

</body>
</html>
