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

// Status aus der Abfrage abrufen GET
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : '';

// Bedingte Abfrage nach dem ausgewählten Status
if ($selectedStatus == 'aktuell' || $selectedStatus == 'anstehend' || $selectedStatus == 'abgeschlossen') {

    $sql = "SELECT auftrag.AuftragID, auftrag.Auftragsstatus, auftrag.Beschreibung, auftrag.Zeitaufwand, GROUP_CONCAT(' ', mitarbeiter.Vorname, ' ', mitarbeiter.Nachname) AS ZuständigeMitarbeiter
            FROM auftrag
            JOIN auftrag_mitarbeiter ON auftrag.AuftragID = auftrag_mitarbeiter.AuftragID
            JOIN mitarbeiter ON auftrag_mitarbeiter.MitarbeiterID = mitarbeiter.MitarbeiterID
            WHERE auftrag.Auftragsstatus = '$selectedStatus'
            GROUP BY auftrag.AuftragID";
} else {
    $sql = "SELECT auftrag.AuftragID, auftrag.Auftragsstatus, auftrag.Beschreibung, auftrag.Zeitaufwand, GROUP_CONCAT(' ', mitarbeiter.Vorname, ' ', mitarbeiter.Nachname) AS ZuständigeMitarbeiter
            FROM auftrag
            JOIN auftrag_mitarbeiter ON auftrag.AuftragID = auftrag_mitarbeiter.AuftragID
            JOIN mitarbeiter ON auftrag_mitarbeiter.MitarbeiterID = mitarbeiter.MitarbeiterID
            GROUP BY auftrag.AuftragID";
}

// Benutzerdaten aus der Datenbank abrufen

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['AuftragID'] . "</td>";
        echo "<td>" . $row['Auftragsstatus'] . "</td>";
        echo "<td>" . $row['Beschreibung'] . "</td>";
        echo "<td>" . $row['ZuständigeMitarbeiter'] . "</td>";
        echo "<td>" . $row['Zeitaufwand'] . "</td>";
        echo "<td>"; ?> <a href="editauftrag.php?AuftragID=<?php echo $row["AuftragID"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
        echo "<td>"; ?> <a href="deleteauftrag.php?AuftragID=<?php echo $row["AuftragID"]; ?>"><button type="button" class="btn btn-danger">Delete</button></a> <?php echo "</td>";
        echo "</tr>";
    }
} else {
    echo "Keine Benutzerdaten gefunden.";
}

$conn->close();
?>
