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

$sql = "SELECT * FROM auftrag WHERE Auftragsstatus = 'abgeschlossen'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['AuftragID'] . "</td>";
        echo "<td>" . $row['Beschreibung'] . "</td>";
        echo "<td>" . $row['Zeitaufwand'] . "</td>";
        echo "<td> </td>";
        echo "<td>"; ?> <a href="editauftrag.php?AuftragID=<?php echo $row["AuftragID"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
        echo "<td>"; ?> <a href="deleteauftrag.php?AuftragID=<?php echo $row["AuftragID"]; ?>"><button type="button" class="btn btn-danger">Delete</button></a> <?php echo "</td>";
        echo "</tr>";
    }
} else {
    echo "Keine Benutzerdaten gefunden.";
}

$conn->close();
?>
