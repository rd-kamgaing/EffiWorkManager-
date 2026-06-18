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
$sql = "SELECT * FROM mitarbeiterdaten";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>"; ?> <a href="editMitarbeiterdaten.php?Mitarbeiter_ID=<?php echo $row["Mitarbeiter_ID"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
        echo "<td>"; ?> <a href="deleteMitarbeiterdaten.php?Mitarbeiter_ID=<?php echo $row["Mitarbeiter_ID"]; ?>"><button type="button" class="btn btn-danger">Delete</button></a> <?php echo "</td>";
        echo "<td>" . $row['Mitarbeiter_ID'] . "</td>";
        echo "<td>" . $row['Geschlecht'] . "</td>";
        echo "<td>" . $row['Vorname'] . "</td>";
        echo "<td>" . $row['Nachname'] . "</td>";
        echo "<td>" . $row['Geburtsdatum'] . "</td>";
        echo "<td>" . $row['Geburtsort'] . "</td>";
        echo "<td>" . $row['Steueridentifikationsnummer'] . "</td>";
        echo "<td>" . $row['Straße'] . ' ' . $row['Hausnummer'] .', '. $row['Wohnort'] .', '. $row['Postleitzahl'] . "</td>";
        echo "<td>" . $row['Land'] . "</td>";
        echo "<td>" . $row['Telefon'] . "</td>";
        echo "<td>" . $row['Mobil'] . "</td>";
        echo "<td>" . $row['Fax'] . "</td>";
        echo "<td>" . $row['Email'] . "</td>";
        echo "<td>" . $row['Taetigkeitsfeld'] . "</td>";
        echo "<td>" . $row['HandwerkskammerNr'] . "</td>";
        echo "<td>" . $row['Arbeitsbeginn'] . "</td>";
        echo "<td>" . $row['Bankname'] . "</td>";
        echo "<td>" . $row['Kontonummer'] . "</td>";
        echo "<td>" . $row['Bankleitzahl'] . "</td>";
        echo "<td>" . $row['Notfallkontakt1_Vorname'] . "</td>";
        echo "<td>" . $row['Notfallkontakt1_Nachname'] . "</td>";
        echo "<td>" . $row['Notfallkontakt1_Telefon'] . "</td>";
        echo "<td>" . $row['Notfallkontakt1_Mobil'] . "</td>";
        echo "<td>" . $row['Notfallkontakt2_Vorname'] . "</td>";
        echo "<td>" . $row['Notfallkontakt2_Nachname'] . "</td>";
        echo "<td>" . $row['Notfallkontakt2_Telefon'] . "</td>";
        echo "<td>" . $row['Notfallkontakt2_Mobil'] . "</td>";




      
        echo "</tr>";
    }
} else {
    echo "Keine Mitarbeiterdaten gefunden.";
}

$conn->close();
?>
